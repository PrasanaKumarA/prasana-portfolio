<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;

final class UploadService
{
    /** @return array{ok: bool, path?: string, original_name?: string, error?: string} */
    public function uploadImage(array $file, string $subDir = 'projects'): array
    {
        return $this->handleUpload(
            $file,
            $subDir,
            (array) Config::get('security.uploads.allowed_image_extensions', ['jpg', 'jpeg', 'png', 'webp']),
            (array) Config::get('security.uploads.allowed_image_mimes', ['image/jpeg', 'image/png', 'image/webp']),
            (int) Config::get('security.uploads.max_image_bytes', 5242880),
            true,
            false
        );
    }

    /** @return array{ok: bool, path?: string, original_name?: string, error?: string} */
    public function uploadResume(array $file): array
    {
        return $this->handleUpload(
            $file,
            'resumes',
            (array) Config::get('security.uploads.allowed_resume_extensions', ['pdf']),
            (array) Config::get('security.uploads.allowed_resume_mimes', ['application/pdf']),
            (int) Config::get('security.uploads.max_resume_bytes', 5242880),
            false,
            true
        );
    }

    /** @return array{ok: bool, path?: string, original_name?: string, error?: string} */
    public function uploadCertificate(array $file): array
    {
        return $this->handleUpload(
            $file,
            'certificates',
            (array) Config::get('security.uploads.allowed_certificate_extensions', ['jpg', 'jpeg', 'png', 'webp', 'pdf']),
            (array) Config::get('security.uploads.allowed_certificate_mimes', ['image/jpeg', 'image/png', 'image/webp', 'application/pdf']),
            (int) Config::get('security.uploads.max_resume_bytes', 5242880),
            false,
            false
        );
    }

    public function deleteUploadedFile(?string $relativePath): void
    {
        if ($relativePath === null || trim($relativePath) === '') {
            return;
        }
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_contains($clean, '..') || str_contains($clean, "\0")) {
            return;
        }

        $uploadsRoot = realpath((string) Config::get('app.paths.uploads', PUBLIC_PATH . '/uploads'));
        if ($uploadsRoot === false) {
            return;
        }

        $target = realpath($uploadsRoot . '/' . $clean);
        if ($target === false) {
            return;
        }

        if (str_starts_with($target, $uploadsRoot . DIRECTORY_SEPARATOR) && is_file($target)) {
            @unlink($target);
        }
    }

    /** @return array{ok: bool, path?: string, original_name?: string, error?: string} */
    private function handleUpload(
        array $file,
        string $subDir,
        array $allowedExtensions,
        array $allowedMimes,
        int $maxBytes,
        bool $requireImageValidation,
        bool $requirePdfMagic
    ): array {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Invalid file upload payload.'];
        }

        $err = (int) $file['error'];
        if ($err === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'No file was uploaded.'];
        }
        if ($err !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => $this->uploadErrorMessage($err)];
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $origName = (string) ($file['name'] ?? '');
        $size = (int) ($file['size'] ?? 0);

        if ($tmpName === '' || !is_file($tmpName)) {
            return ['ok' => false, 'error' => 'Temporary upload file is missing.'];
        }

        $isTesting = defined('APP_TESTING') && APP_TESTING === true;
        if (!$isTesting && !is_uploaded_file($tmpName)) {
            return ['ok' => false, 'error' => 'Invalid upload source.'];
        }

        if ($size <= 0 || $size > $maxBytes) {
            $maxMb = round($maxBytes / (1024 * 1024), 1);
            return ['ok' => false, 'error' => "File size must be between 1 byte and {$maxMb} MB."];
        }

        if (str_contains($origName, "\0") || str_contains($origName, '..')) {
            return ['ok' => false, 'error' => 'Invalid filename detected.'];
        }

        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions, true)) {
            return [
                'ok' => false,
                'error' => 'Unsupported file extension. Allowed: ' . implode(', ', $allowedExtensions) . '.',
            ];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = (string) $finfo->file($tmpName);
        if (!in_array($detectedMime, $allowedMimes, true)) {
            return ['ok' => false, 'error' => 'File content MIME type is not permitted.'];
        }

        if ($ext === 'pdf' || $requirePdfMagic) {
            if ($detectedMime !== 'application/pdf' || !$this->hasPdfHeader($tmpName)) {
                return ['ok' => false, 'error' => 'Uploaded file is not a valid PDF document.'];
            }
        } else {
            if ($requireImageValidation || str_starts_with($detectedMime, 'image/')) {
                $imageInfo = @getimagesize($tmpName);
                if ($imageInfo === false || !in_array($imageInfo['mime'] ?? '', $allowedMimes, true)) {
                    return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
                }
            }
        }

        $safeSubDir = preg_replace('/[^a-zA-Z0-9_-]/', '', $subDir) ?: 'misc';
        $uploadsRoot = (string) Config::get('app.paths.uploads', PUBLIC_PATH . '/uploads');
        $destDir = $uploadsRoot . '/' . $safeSubDir;
        if (!is_dir($destDir) && !@mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            return ['ok' => false, 'error' => 'Unable to prepare upload destination directory.'];
        }

        $canonicalExt = $detectedMime === 'image/jpeg' && $ext === 'jpeg' ? 'jpg' : $ext;
        $storedName = bin2hex(random_bytes(16)) . '.' . $canonicalExt;
        $destPath = $destDir . '/' . $storedName;

        $moved = $isTesting ? @copy($tmpName, $destPath) : @move_uploaded_file($tmpName, $destPath);
        if (!$moved) {
            return ['ok' => false, 'error' => 'Failed to save uploaded file.'];
        }

        @chmod($destPath, 0644);
        $cleanOrig = preg_replace('/[^a-zA-Z0-9._ -]/', '_', basename($origName)) ?: $storedName;

        return [
            'ok' => true,
            'path' => $safeSubDir . '/' . $storedName,
            'original_name' => mb_substr($cleanOrig, 0, 180),
        ];
    }

    private function hasPdfHeader(string $path): bool
    {
        $fh = @fopen($path, 'rb');
        if ($fh === false) {
            return false;
        }
        $bytes = fread($fh, 8);
        fclose($fh);
        return is_string($bytes) && str_starts_with($bytes, '%PDF-');
    }

    private function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Uploaded file exceeds maximum allowed size.',
            UPLOAD_ERR_PARTIAL => 'File upload was interrupted.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server temporary directory is unavailable.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write uploaded file to disk.',
            default => 'File upload failed.',
        };
    }
}
