<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Profile extends BaseModel
{
    protected string $table = 'profiles';

    public function getPrimary(): array
    {
        $stmt = $this->pdo()->query('SELECT * FROM profiles ORDER BY id ASC LIMIT 1');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (is_array($row)) {
            return $row;
        }

        return [
            'id' => 1,
            'full_name' => 'Prasana Kumar A',
            'headline' => 'DevOps Engineer & Software Developer',
            'short_bio' => '',
            'full_bio' => '',
            'about_education' => '',
            'technical_interests' => '',
            'fellowship_journey' => '',
            'career_objectives' => '',
            'profile_image' => null,
            'email' => '',
            'location' => '',
            'availability_status' => '',
            'is_available' => 1,
            'resume_path' => null,
            'resume_filename' => null,
            'resume_updated_at' => null,
        ];
    }

    public function updateProfile(array $data): bool
    {
        $existing = $this->pdo()->query('SELECT id FROM profiles ORDER BY id ASC LIMIT 1')->fetchColumn();
        if ($existing === false) {
            $stmt = $this->pdo()->prepare(
                'INSERT INTO profiles (full_name, headline, short_bio, full_bio, profile_image, email, location, availability_status, is_available)
                 VALUES (:full_name, :headline, :short_bio, :full_bio, :profile_image, :email, :location, :availability_status, :is_available)'
            );
            return $stmt->execute([
                'full_name' => $data['full_name'],
                'headline' => $data['headline'],
                'short_bio' => $data['short_bio'],
                'full_bio' => $data['full_bio'],
                'profile_image' => $data['profile_image'],
                'email' => $data['email'],
                'location' => $data['location'],
                'availability_status' => $data['availability_status'],
                'is_available' => (int) $data['is_available'],
            ]);
        }

        $stmt = $this->pdo()->prepare(
            'UPDATE profiles SET
                full_name = :full_name,
                headline = :headline,
                short_bio = :short_bio,
                full_bio = :full_bio,
                profile_image = :profile_image,
                email = :email,
                location = :location,
                availability_status = :availability_status,
                is_available = :is_available
             WHERE id = :id'
        );
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'headline' => $data['headline'],
            'short_bio' => $data['short_bio'],
            'full_bio' => $data['full_bio'],
            'profile_image' => $data['profile_image'],
            'email' => $data['email'],
            'location' => $data['location'],
            'availability_status' => $data['availability_status'],
            'is_available' => (int) $data['is_available'],
            'id' => (int) $existing,
        ]);
    }

    public function updateAbout(array $data): bool
    {
        $existing = $this->pdo()->query('SELECT id FROM profiles ORDER BY id ASC LIMIT 1')->fetchColumn();
        if ($existing === false) {
            return false;
        }
        $stmt = $this->pdo()->prepare(
            'UPDATE profiles SET
                full_bio = :full_bio,
                about_education = :about_education,
                technical_interests = :technical_interests,
                fellowship_journey = :fellowship_journey,
                career_objectives = :career_objectives
             WHERE id = :id'
        );
        return $stmt->execute([
            'full_bio' => $data['full_bio'],
            'about_education' => $data['about_education'],
            'technical_interests' => $data['technical_interests'],
            'fellowship_journey' => $data['fellowship_journey'],
            'career_objectives' => $data['career_objectives'],
            'id' => (int) $existing,
        ]);
    }

    public function updateResume(?string $path, ?string $filename): bool
    {
        $existing = $this->pdo()->query('SELECT id FROM profiles ORDER BY id ASC LIMIT 1')->fetchColumn();
        if ($existing === false) {
            return false;
        }
        $stmt = $this->pdo()->prepare(
            'UPDATE profiles
             SET resume_path = :path, resume_filename = :filename, resume_updated_at = ' . ($path !== null ? 'NOW()' : 'NULL') . '
             WHERE id = :id'
        );
        return $stmt->execute([
            'path' => $path,
            'filename' => $filename,
            'id' => (int) $existing,
        ]);
    }
}
