<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(DefaultUserSeeder::class);
        $this->call(SettingTableSeeder::class);
        $this->call(CreateCountriesSeeder::class);
        $this->call(DefaultPermissionSeeder::class);
        $this->call(DefaultRoleSeeder::class);
        $this->call(DefaultCurrenciesSeeder::class);
        $this->call(DefaultStaffSeeder::class);
        $this->call(AddAboutExperienceFieldInSettingSeeder::class);
        $this->call(AddAboutUsImageFieldsSettingSeeder::class);
        $this->call(AddEmailVerifiedFieldSettingTableSeeder::class);
        $this->call(AddFieldsSettingTableSeeder::class);
        $this->call(AddFrontSliderSettingTableSeeder::class);
        $this->call(AddTwoFieldsSettingSeeder::class);
        // 
    }
}
