<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Core\Database;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SkillCategory;
use PDOException;
use Tests\TestCase;

final class DatabaseAndModelsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestDatabase(true);
    }

    public function testAllRequiredTablesAndSeedDataExist(): void
    {
        $pdo = Database::connection();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN) ?: [];

        $expected = [
            'admins', 'profiles', 'skills', 'skill_categories', 'experiences',
            'projects', 'project_categories', 'project_images', 'education',
            'certifications', 'social_links', 'messages', 'site_settings', 'audit_logs',
        ];
        foreach ($expected as $t) {
            $this->assertContains($t, $tables);
        }

        $this->assertSame(25, (new Skill())->countAll());
        $this->assertSame(7, (new Project())->countAll());
        $this->assertSame(1, (new Experience())->countAll());
        $this->assertSame(1, (new Education())->countAll());
        $this->assertSame(0, (new Certification())->countAll());
    }

    public function testForeignKeyConstraintsProtectCategoriesAndCascadeProjectImages(): void
    {
        $skillCat = new SkillCategory();
        $this->assertGreaterThan(0, $skillCat->countSkills(1));

        $this->expectException(PDOException::class);
        $skillCat->deleteById(1);
    }

    public function testProjectImagesCascadeOnProjectDelete(): void
    {
        $projectModel = new Project();
        $imgModel = new ProjectImage();

        $pid = $projectModel->create([
            'category_id' => 1,
            'title' => 'Temp Infra Project',
            'slug' => '',
            'short_description' => 'Short summary',
            'description' => 'Full details',
            'tech_stack' => 'Docker, Linux',
            'thumbnail_path' => null,
            'github_url' => 'https://github.com/PrasanaKumarA',
            'live_url' => '',
            'status' => 'completed',
            'start_date' => '',
            'completion_date' => '',
            'is_featured' => 0,
            'is_visible' => 1,
            'display_order' => 99,
        ]);

        $imgModel->addImage($pid, 'projects/demo.png', 'Screenshot', 1);
        $this->assertCount(1, $imgModel->forProject($pid));

        $projectModel->deleteById($pid);
        $this->assertCount(0, $imgModel->forProject($pid));
    }

    public function testSqlInjectionInputIsHandledSafelyByPreparedStatements(): void
    {
        $skillModel = new Skill();
        $catModel = new SkillCategory();
        $payload = "' OR 1=1; DROP TABLE projects; --";

        $id = $skillModel->create([
            'category_id' => 1,
            'name' => $payload,
            'icon' => 'bi-shield',
            'is_featured' => 0,
            'display_order' => 99,
            'is_active' => 1,
        ]);

        $fetched = $skillModel->find($id);
        $this->assertNotNull($fetched);
        $this->assertSame($payload, $fetched['name']);

        // Search with SQLi string should safely return only the literal row
        $res = $skillModel->paginateList($payload, '', '', 'order', 'ASC', 1);
        $this->assertCount(1, $res['items']);
        $this->assertSame(7, (new Project())->countAll());
        $this->assertSame(4, $catModel->countAll());
    }

    public function testCrudAcrossExperienceEducationCertificationsMessagesAndSettings(): void
    {
        $expModel = new Experience();
        $expId = $expModel->create([
            'organization' => 'Open Source Org',
            'role' => 'Linux Volunteer',
            'location' => 'Remote',
            'employment_type' => 'Volunteer',
            'start_date' => '2024-05-01',
            'end_date' => '2024-08-01',
            'is_current' => 0,
            'summary' => 'Helped test Linux setups.',
            'responsibilities' => "Testing\nDocs",
            'display_order' => 2,
            'is_visible' => 1,
        ]);
        $this->assertNotNull($expModel->find($expId));
        $expModel->deleteById($expId);
        $this->assertNull($expModel->find($expId));

        $eduModel = new Education();
        $eduId = $eduModel->create([
            'qualification' => 'Higher Secondary',
            'institution' => 'Demo School',
            'location' => 'Tamil Nadu',
            'start_year' => '2020',
            'end_year' => '2022',
            'score_label' => 'Percentage',
            'score_value' => '80%',
            'description' => 'Computer Science stream',
            'display_order' => 2,
            'is_visible' => 1,
        ]);
        $this->assertNotNull($eduModel->find($eduId));
        $eduModel->deleteById($eduId);

        $msgModel = new Message();
        $msgId = $msgModel->create([
            'sender_name' => 'Reviewer',
            'sender_email' => 'reviewer@example.org',
            'subject' => 'Integration Check',
            'message_body' => 'Testing message CRUD storage and read status.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
        ]);
        $this->assertSame(1, $msgModel->countUnread());
        $msgModel->markRead($msgId);
        $this->assertSame(0, $msgModel->countUnread());
        $msgModel->markUnread($msgId);
        $this->assertSame(1, $msgModel->countUnread());
        $msgModel->deleteById($msgId);

        $settings = new SiteSetting();
        $settings->upsertMany(['site_brand_name' => 'Prasana Dev'], 'general');
        $all = $settings->allKeyed();
        $this->assertSame('Prasana Dev', $all['site_brand_name']);
        $this->assertGreaterThan(0, (new ProjectCategory())->countAll());
    }
}
