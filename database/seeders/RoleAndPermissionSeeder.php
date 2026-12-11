<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Profil & Pemerintahan
            'manage_village_profile',
            'manage_village_history',
            'manage_village_officials',
            'manage_village_institutions',
            // Data & SID
            'manage_statistics',
            'manage_sid_data',
            'manage_village_indexes',
            // Keuangan & Pembangunan
            'manage_budgets',
            'manage_realizations',
            'manage_planning_documents',
            'manage_development_projects',
            // Pelayanan & Pengaduan
            'manage_services',
            'process_service_requests',
            'approve_service_requests',
            'manage_complaints',
            // PPID
            'manage_ppid_documents',
            'process_ppid_requests',
            // Potensi, UMKM, Peta
            'manage_potentials',
            'manage_umkm_bumdes',
            'manage_agriculture',
            'manage_tourism_culture',
            'manage_digital_maps',
            // Konten & Partisipasi
            'manage_news',
            'manage_agendas',
            'manage_galleries',
            'moderate_aspirations',
            'manage_surveys_meetings',
            'manage_chatbot',
            // Sistem, Keamanan & Evaluasi Lomba
            'manage_users',
            'manage_roles_permissions',
            'view_audit_logs',
            'manage_backups',
            'manage_settings',
            'manage_competition_evaluation',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $rolesMap = [
            'super_admin' => $permissions,
            'admin_desa' => [
                'manage_village_profile',
                'manage_village_history',
                'manage_village_officials',
                'manage_village_institutions',
                'manage_agendas',
                'moderate_aspirations',
                'manage_surveys_meetings',
                'manage_development_projects',
                'manage_settings',
                'manage_competition_evaluation',
            ],
            'operator_keuangan' => [
                'manage_budgets',
                'manage_realizations',
                'manage_planning_documents',
                'manage_development_projects',
                'manage_competition_evaluation',
            ],
            'operator_pelayanan' => [
                'manage_services',
                'process_service_requests',
                'approve_service_requests',
                'manage_complaints',
                'moderate_aspirations',
            ],
            'operator_ppid' => [
                'manage_ppid_documents',
                'process_ppid_requests',
                'manage_planning_documents',
            ],
            'operator_data' => [
                'manage_statistics',
                'manage_sid_data',
                'manage_village_indexes',
                'manage_digital_maps',
                'manage_potentials',
                'manage_umkm_bumdes',
                'manage_agriculture',
                'manage_tourism_culture',
            ],
            'editor' => [
                'manage_news',
                'manage_agendas',
                'manage_galleries',
                'manage_chatbot',
            ],
        ];

        foreach ($rolesMap as $roleName => $rolePerms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePerms);
        }

        $demoUsers = [
            [
                'email' => 'superadmin@kamiri.desa.id',
                'name' => 'Super Admin Sistem [DEMO]',
                'position' => 'Administrator Utama Sistem',
                'role' => 'super_admin',
            ],
            [
                'email' => 'admin@kamiri.desa.id',
                'name' => 'Admin Pemerintah Desa [DEMO]',
                'position' => 'Sekretaris / Admin Desa',
                'role' => 'admin_desa',
            ],
            [
                'email' => 'keuangan@kamiri.desa.id',
                'name' => 'Operator Keuangan Desa [DEMO]',
                'position' => 'Kaur Keuangan',
                'role' => 'operator_keuangan',
            ],
            [
                'email' => 'pelayanan@kamiri.desa.id',
                'name' => 'Operator Pelayanan Publik [DEMO]',
                'position' => 'Kasi Pelayanan',
                'role' => 'operator_pelayanan',
            ],
            [
                'email' => 'ppid@kamiri.desa.id',
                'name' => 'Operator PPID Desa [DEMO]',
                'position' => 'Petugas PPID Desa',
                'role' => 'operator_ppid',
            ],
            [
                'email' => 'data@kamiri.desa.id',
                'name' => 'Operator Data & SID [DEMO]',
                'position' => 'Operator SID & Peta',
                'role' => 'operator_data',
            ],
            [
                'email' => 'editor@kamiri.desa.id',
                'name' => 'Editor Konten Redaksi [DEMO]',
                'position' => 'Tim Redaksi Website',
                'role' => 'editor',
            ],
        ];

        foreach ($demoUsers as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'position' => $item['position'],
                    'password' => Hash::make('KamiriSmart2026!'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$item['role']]);
        }
    }
}
