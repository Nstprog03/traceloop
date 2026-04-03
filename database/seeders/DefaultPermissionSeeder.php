<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class DefaultPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            [
                'name' => 'manage_staff',
                'display_name' => 'Manage Staff',
            ],
            [
                'name' => 'manage_settings',
                'display_name' => 'Manage Settings',
            ],
            [
                'name' => 'manage_countries',
                'display_name' => 'Manage Countries',
            ],
            [
                'name' => 'manage_states',
                'display_name' => 'Manage States',
            ],
            [
                'name' => 'manage_cities',
                'display_name' => 'Manage Cities',
            ],
            [
                'name' => 'manage_roles',
                'display_name' => 'Manage Roles',
            ],
            [
                'name' => 'manage_currencies',
                'display_name' => 'Manage Currencies',
            ],
            [
                'name' => 'manage_admin_dashboard',
                'display_name' => 'Manage Admin Dashboard',
            ],
            [
                'name' => 'manage_ethnicity',
                'display_name' => 'Manage Ethnicity',
            ],
            [
                'name' => 'manage_quality',
                'display_name' => 'Manage Quality',
            ],
            [
                'name' => 'manage_language',
                'display_name' => 'Manage Language',
            ],
            [
                'name' => 'manage_donor_program',
                'display_name' => 'Manage Donor Program',
            ],
            [
                'name' => 'manage_donor',
                'display_name' => 'Manage Donor',
            ],
            [
                'name' => 'manage_donor_inventory',
                'display_name' => 'Manage Donor Inventory',
            ],
            [
                'name' => 'manage_allergies',
                'display_name' => 'Manage Allergies',
            ],
            [
                'name' => 'manage_questions',
                'display_name' => 'Manage Questions',
            ],
            [
                'name' => 'manage_question_categories',
                'display_name' => 'Manage Question Categories',
            ],
            [
                'name' => 'manage_equipments',
                'display_name' => 'Manage Equipments',
            ],
            [
                'name' => 'manage_forms',
                'display_name' => 'Manage Forms',
            ],
            [
                'name' => 'manage_queue',
                'display_name' => 'Manage Queue',
            ],
            [
                'name' => 'manage_consumable_items_inventory',
                'display_name' => 'Manage Consumable Items Inventory',
            ],
            [
                'name' => 'manage_whitelist_IP',
                'display_name' => 'Manage Whitelist IP',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate($permission);
        }
    }
}
