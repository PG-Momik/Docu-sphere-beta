<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menus')->insert([
            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'url' => '/dashboard',
                'icon' => 'DashboardIcon',
                'parent_id' => null,
                'order' => 1,
            ],
            [
                'key' => 'documents',
                'label' => 'Documents',
                'url' => '/documents',
                'icon' => 'FileTextIcon',
                'parent_id' => null,
                'order' => 2,
            ],
            [
                'key' => 'tags',
                'label' => 'Tags',
                'url' => '/tags',
                'icon' => 'TagIcon',
                'parent_id' => null,
                'order' => 3,
            ],
            [
                'key' => 'settings',
                'label' => 'Settings',
                'url' => '/settings',
                'icon' => 'SettingsIcon',
                'parent_id' => null,
                'order' => 4,
            ],
            [
                'key' => 'doc-history',
                'label' => 'Revision History',
                'url' => '/documents/history',
                'icon' => 'HistoryIcon',
                'parent_id' => 2,
                'order' => 1,
            ],
        ]);
    }
}
