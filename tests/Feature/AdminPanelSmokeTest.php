<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Facades\Filament;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelSmokeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);

        $superAdmin = User::where('email', 'superadmin@kamiri.desa.id')->firstOrFail();

        $this->actingAs($superAdmin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_super_admin_can_open_dashboard_and_readiness_page(): void
    {
        $this->get('/admin')->assertOk();
        $this->get('/admin/competition-readiness')->assertOk();
        $this->get('/admin/profile')->assertOk();
    }

    public function test_super_admin_can_open_every_resource_list_page(): void
    {
        $routes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(function (Route $route): bool {
                $name = $route->getName() ?? '';

                return str_starts_with($name, 'filament.admin.resources.')
                    && str_ends_with($name, '.index');
            });

        $this->assertGreaterThan(60, $routes->count());

        foreach ($routes as $route) {
            $response = $this->get('/'.ltrim($route->uri(), '/'));
            $this->assertSame(200, $response->status(), 'Gagal membuka resource: '.$route->getName());
        }
    }

    public function test_super_admin_can_mount_create_modal_for_every_writable_resource(): void
    {
        $files = File::glob(app_path('Filament/Resources/*/Pages/List*.php'));
        $tested = 0;

        foreach ($files as $file) {
            if (! str_contains(File::get($file), 'CreateAction::make')) {
                continue;
            }

            $relative = Str::after($file, app_path());
            $relative = ltrim(str_replace(['/', '\\'], '\\', $relative), '\\');
            $class = 'App\\'.str_replace('.php', '', $relative);

            $this->assertTrue(class_exists($class), 'Kelas halaman tidak ditemukan: '.$class);

            Livewire::test($class)
                ->mountAction('create')
                ->assertHasNoErrors();

            $tested++;
        }

        $this->assertGreaterThan(50, $tested);
    }
}
