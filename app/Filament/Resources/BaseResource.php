<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;

/**
 * Resource dasar untuk seluruh modul admin Desa Kamiri.
 *
 * Hak akses didelegasikan ke kebijakan terpusat (App\Providers\AppServiceProvider)
 * sehingga setiap resource cukup mendeklarasikan permission Spatie yang relevan.
 */
abstract class BaseResource extends Resource
{
    /**
     * Permission Spatie yang dibutuhkan untuk membuka resource ini.
     */
    protected static ?string $permission = null;

    public static function getPermissionName(): ?string
    {
        return static::$permission;
    }
}
