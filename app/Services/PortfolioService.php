<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Request;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SocialLink;

final class PortfolioService
{
    public function getHomeData(?Request $request = null): array
    {
        $profile = (new Profile())->getPrimary();
        $settings = (new SiteSetting())->allKeyed();
        $skillModel = new Skill();
        $skillGroups = $skillModel->allActiveGrouped();
        $featuredSkills = $skillModel->featured();
        $experiences = (new Experience())->allVisible();
        $projectCategories = (new ProjectCategory())->allActive();
        $projects = (new Project())->allVisible();
        $education = (new Education())->allVisible();
        $certifications = (new Certification())->allVisible();
        $socialLinks = (new SocialLink())->allVisible();

        $baseUrl = $this->resolveCanonicalBase($settings, $request);

        return [
            'profile' => $profile,
            'settings' => $settings,
            'skillGroups' => $skillGroups,
            'featuredSkills' => $featuredSkills,
            'experiences' => $experiences,
            'projectCategories' => $projectCategories,
            'projects' => $projects,
            'education' => $education,
            'certifications' => $certifications,
            'socialLinks' => $socialLinks,
            'seo' => [
                'title' => $settings['site_title'] ?? ($profile['full_name'] . ' | Portfolio'),
                'description' => $settings['meta_description'] ?? ($profile['short_bio'] ?? ''),
                'keywords' => $settings['meta_keywords'] ?? '',
                'og_title' => $settings['og_title'] ?? ($settings['site_title'] ?? $profile['full_name']),
                'og_description' => $settings['og_description'] ?? ($settings['meta_description'] ?? ''),
                'canonical_url' => $baseUrl . '/',
                'robots' => ($settings['robots_index'] ?? '1') === '1' ? 'index, follow' : 'noindex, nofollow',
            ],
        ];
    }

    public function resolveCanonicalBase(array $settings, ?Request $request = null): string
    {
        $configured = trim((string) ($settings['canonical_base_url'] ?? ''));
        if ($configured !== '' && filter_var($configured, FILTER_VALIDATE_URL) !== false) {
            return rtrim($configured, '/');
        }
        $envUrl = trim((string) config('app.url', ''));
        if ($envUrl !== '' && $request === null) {
            return rtrim($envUrl, '/');
        }
        if ($request !== null) {
            return $request->baseUrl();
        }
        return 'http://localhost:8000';
    }
}
