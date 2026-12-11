<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\ModulePermissions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerModuleAuthorization();
    }

    /**
     * Otorisasi terpusat untuk seluruh modul admin.
     *
     * Filament memeriksa ability CRUD terhadap model. Setiap model dipetakan
     * ke satu permission Spatie pada App\Modules\ModulePermissions sehingga
     * hak akses tetap konsisten dan mudah diaudit.
     */
    protected function registerModuleAuthorization(): void
    {
        $abilities = [
            'viewAny', 'view', 'create', 'update', 'delete', 'deleteAny',
            'restore', 'restoreAny', 'forceDelete', 'forceDeleteAny',
            'reorder', 'replicate',
        ];

        Gate::before(function (User $user, string $ability, array $arguments = []) use ($abilities): ?bool {
            if ($user->hasRole('super_admin')) {
                return true;
            }

            if (! in_array($ability, $abilities, true) || empty($arguments[0])) {
                return null;
            }

            $subject = $arguments[0];
            $class = is_object($subject) ? $subject::class : $subject;

            if (! is_string($class) || ! class_exists($class)) {
                return null;
            }

            $permission = ModulePermissions::for($class);

            if (! $permission) {
                return null;
            }

            return $user->hasPermissionTo($permission);
        });
    }
}

