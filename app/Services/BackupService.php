<?php

namespace App\Services;

use App\Models\BackupLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BackupService
{
    public function createBackup(?User $user = null, string $type = 'manual', ?string $notes = null): BackupLog
    {
        $timestamp = now()->format('Ymd_His');
        $fileName = "backup_web_desa_kamiri_{$timestamp}.json";
        $relativePath = "backups/{$fileName}";

        $tables = collect(Schema::getTableListing(Schema::getCurrentSchemaListing(), false))
            ->sort()
            ->values();
        $payload = [
            'generated_at' => now()->toIso8601String(),
            'database' => config('database.connections.'.config('database.default').'.database'),
            'tables' => [],
        ];

        foreach ($tables as $table) {
            $tableName = str_contains($table, '.') ? explode('.', $table)[1] : $table;
            $payload['tables'][$tableName] = DB::table($tableName)->get()->toArray();
        }

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        Storage::disk('private')->put($relativePath, $json);
        $size = Storage::disk('private')->size($relativePath);

        return BackupLog::create([
            'created_by' => $user?->id,
            'file_name' => $fileName,
            'disk' => 'private',
            'file_path' => $relativePath,
            'file_size_bytes' => $size,
            'status' => 'completed',
            'type' => $type,
            'notes' => $notes ?? 'Ekspor cadangan data terstruktur ke penyimpanan privat.',
            'backed_up_at' => now(),
        ]);
    }
}
