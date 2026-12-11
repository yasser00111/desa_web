<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\BackupService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupServiceTest extends TestCase
{
    public function test_backup_creates_a_private_json_export_and_log(): void
    {
        Storage::fake('private');

        $user = User::factory()->create();
        $log = app(BackupService::class)->createBackup($user, 'manual', 'Uji backup otomatis.');

        $this->assertSame('completed', $log->status);
        $this->assertSame('manual', $log->type);
        $this->assertSame($user->id, $log->created_by);
        $this->assertSame('private', $log->disk);
        $this->assertGreaterThan(0, $log->file_size_bytes);

        Storage::disk('private')->assertExists($log->file_path);

        $payload = json_decode(Storage::disk('private')->get($log->file_path), true);

        $this->assertIsArray($payload);
        $this->assertArrayHasKey('generated_at', $payload);
        $this->assertArrayHasKey('tables', $payload);
        $this->assertArrayHasKey('users', $payload['tables']);
        $this->assertArrayHasKey('villages', $payload['tables']);

        // Ekspor tidak boleh menarik tabel dari database lain pada server yang sama.
        foreach (array_keys($payload['tables']) as $table) {
            $this->assertStringNotContainsString('.', $table);
        }
    }
}
