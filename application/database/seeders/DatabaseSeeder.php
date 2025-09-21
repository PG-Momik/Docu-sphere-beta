<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('PRAGMA foreign_keys=OFF;');
        Document::truncate();
        Tag::truncate();
        DB::table('document_tag')->truncate();
        DB::statement('PRAGMA foreign_keys=ON;');

        $tags = Tag::factory()->createMany([
            ['name' => 'laravel', 'color' => '#f55247'],
            ['name' => 'vue', 'color' => '#42b883'],
            ['name' => 'important', 'color' => '#ffc107'],
            ['name' => 'project', 'color' => '#007bff'],
            ['name' => 'guide', 'color' => '#6f42c1'],
            ['name' => 'handbook', 'color' => '#6c757d'],
        ]);

        // --- A simple root-level document ---
        Document::factory()->create([
            'title' => 'Welcome Document',
            'content' => file_get_contents(__DIR__.'/markdown/welcome.md'),
        ])->tags()->attach($tags->where('name', 'important')->pluck('id'));

        // --- A folder with complex documents inside ---
        $projectFolder = Document::factory()->create([
            'title' => 'Project Phoenix',
            'is_folder' => true, 'content' => null,
        ]);
        Document::factory()->create([
            'title' => 'API Design Specification',
            'parent_id' => $projectFolder->id,
            'order' => 0,
            'content' => file_get_contents(__DIR__.'/markdown/api_spec.md'),
        ])->tags()->attach($tags->whereIn('name', ['laravel', 'project'])->pluck('id'));

        Document::factory()->create([
            'title' => 'Frontend Planning',
            'parent_id' => $projectFolder->id,
            'order' => 1,
            'content' => file_get_contents(__DIR__.'/markdown/frontend_plan.md'),
        ])->tags()->attach($tags->whereIn('name', ['vue', 'project'])->pluck('id'));

        // --- A deeply nested folder structure with guides ---
        $handbookFolder = Document::factory()->create([
            'title' => 'Company Handbook', 'is_folder' => true, 'content' => null, 'order' => 1,
        ]);
        $engineeringFolder = Document::factory()->create([
            'title' => 'Engineering', 'parent_id' => $handbookFolder->id, 'is_folder' => true, 'order' => 0,
        ]);
        $standardsFolder = Document::factory()->create([
            'title' => 'Coding Standards', 'parent_id' => $engineeringFolder->id, 'is_folder' => true, 'order' => 0,
        ]);

        Document::factory()->create([
            'title' => 'PHP Style Guide',
            'parent_id' => $standardsFolder->id,
            'order' => 0,
            'content' => file_get_contents(__DIR__.'/markdown/php_guide.md'),
        ])->tags()->attach($tags->whereIn('name', ['laravel', 'guide'])->pluck('id'));

        Document::factory()->create([
            'title' => 'Vue.js Best Practices',
            'parent_id' => $standardsFolder->id,
            'order' => 1,
            'content' => file_get_contents(__DIR__.'/markdown/vue_guide.md'),
        ])->tags()->attach($tags->whereIn('name', ['vue', 'guide'])->pluck('id'));

        // --- A trashed document ---
        Document::factory()->create([
            'title' => 'Old Meeting Notes',
            'content' => '# Old Meeting Notes\n\nThese are no longer relevant.',
            'deleted_at' => now(),
        ]);

        // --- A trashed folder ---
        $trashedFolder = Document::factory()->create([
            'title' => 'Archived Project', 'is_folder' => true, 'deleted_at' => now(),
        ]);
        Document::factory()->create([
            'title' => 'Archived Plans', 'parent_id' => $trashedFolder->id,
        ]);
    }
}