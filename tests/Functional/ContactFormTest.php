<?php

declare(strict_types=1);

namespace Tests\Functional;

use App\Models\Message;
use App\Services\CsrfService;
use Tests\TestCase;

final class ContactFormTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetTestDatabase(true);
        $this->createTestAdmin();
    }

    public function testValidContactSubmissionStoresMessageAndAdminCanManageIt(): void
    {
        $token = CsrfService::token();
        $resp = $this->dispatch('POST', '/contact', [
            '_csrf_token' => $token,
            'sender_name' => 'Ananya',
            'sender_email' => 'ananya@example.org',
            'subject' => 'DevOps Collaboration',
            'message_body' => 'Hello Prasana, reaching out regarding your Kubernetes deployment setup.',
            'company_website' => '',
        ], [], [], ['accept' => 'application/json']);

        $this->assertSame(201, $resp->status());
        $json = json_decode($resp->body(), true);
        $this->assertTrue($json['ok']);

        $msgModel = new Message();
        $this->assertSame(1, $msgModel->countUnread());
        $latest = $msgModel->latest(1);
        $msgId = (int) $latest[0]['id'];

        $this->loginAsTestAdmin();
        $viewResp = $this->dispatch('GET', "/admin/messages/{$msgId}");
        $this->assertSame(200, $viewResp->status());
        $this->assertStringContainsString('DevOps Collaboration', $viewResp->body());
        $this->assertSame(0, $msgModel->countUnread());

        $delResp = $this->dispatch('POST', "/admin/messages/{$msgId}/delete", [
            '_csrf_token' => CsrfService::token(),
        ]);
        $this->assertSame(302, $delResp->status());
        $this->assertSame(0, $msgModel->countAll());
    }

    public function testContactRejectsInvalidEmailEmptyInputsSpamAndRateLimits(): void
    {
        $token = CsrfService::token();

        // Missing CSRF
        $noCsrf = $this->dispatch('POST', '/contact', [
            'sender_name' => 'Test',
            'sender_email' => 'test@example.org',
            'subject' => 'Hello',
            'message_body' => 'Valid message length here.',
        ]);
        $this->assertSame(403, $noCsrf->status());

        // Invalid email + empty subject
        $invalid = $this->dispatch('POST', '/contact', [
            '_csrf_token' => $token,
            'sender_name' => 'Test',
            'sender_email' => 'bad-email',
            'subject' => '',
            'message_body' => 'Valid length message body.',
        ], [], [], ['accept' => 'application/json']);
        $this->assertSame(422, $invalid->status());
        $json = json_decode($invalid->body(), true);
        $this->assertArrayHasKey('sender_email', $json['errors']);
        $this->assertArrayHasKey('subject', $json['errors']);

        // Honeypot spam rejected
        $spam = $this->dispatch('POST', '/contact', [
            '_csrf_token' => $token,
            'sender_name' => 'Bot',
            'sender_email' => 'bot@example.org',
            'subject' => 'Buy links',
            'message_body' => 'Legitimate looking length message from bot.',
            'company_website' => 'https://spam.invalid',
        ], [], [], ['accept' => 'application/json']);
        $this->assertSame(422, $spam->status());
        $this->assertSame(0, (new Message())->countAll());

        // Rate limit after 5 valid submissions
        for ($i = 1; $i <= 5; $i++) {
            $ok = $this->dispatch('POST', '/contact', [
                '_csrf_token' => $token,
                'sender_name' => 'User ' . $i,
                'sender_email' => "user{$i}@example.org",
                'subject' => 'Subject ' . $i,
                'message_body' => 'Testing rate limit threshold with valid content.',
            ], [], [], ['accept' => 'application/json'], ['REMOTE_ADDR' => '192.0.2.10']);
            $this->assertSame(201, $ok->status());
        }

        $limited = $this->dispatch('POST', '/contact', [
            '_csrf_token' => $token,
            'sender_name' => 'User 6',
            'sender_email' => 'user6@example.org',
            'subject' => 'Too many',
            'message_body' => 'This 6th rapid submission should be rate limited.',
        ], [], [], ['accept' => 'application/json'], ['REMOTE_ADDR' => '192.0.2.10']);
        $this->assertSame(429, $limited->status());
    }
}
