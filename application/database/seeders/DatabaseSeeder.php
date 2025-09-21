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
        // For SQLite, it's often easier to just delete the file.
        // For other DBs, this ensures a clean slate.
        DB::statement('PRAGMA foreign_keys=OFF;');
        Document::truncate();
        Tag::truncate();
        DB::table('document_tag')->truncate();
        DB::statement('PRAGMA foreign_keys=ON;');


        // 1. --- Create some tags to be used later ---
        $tags = Tag::factory()->createMany([
            ['name' => 'laravel', 'color' => '#f55247'],
            ['name' => 'vue', 'color' => '#42b883'],
            ['name' => 'important', 'color' => '#ffc107'],
            ['name' => 'project-alpha', 'color' => '#007bff'],
            ['name' => 'research', 'color' => '#6f42c1'],
        ]);


        // 2. --- A simple root-level document ---
        $doc1 = Document::factory()->create([
            'title' => 'My First Document',
            'content' => '# Welcome! This is a simple document at the root level.',
            'is_starred' => true,
        ]);
        $doc1->tags()->attach($tags->whereIn('name', ['laravel', 'important'])->pluck('id'));


        // 3. --- A document with multiple revisions ---
        $docWithRevisions = Document::factory()->create([
            'title' => 'Document with Version History',
            'content' => '# Version 3! The latest and greatest content.',
        ]);
        // The factory already created the 1st revision. Let's add more.
        $docWithRevisions->revisions()->create([
            'content' => '# Version 2! An update.',
            'created_at' => now()->subDay(),
        ]);
        $docWithRevisions->revisions()->create([
            'content' => '# Version 1! The original idea.',
            'created_at' => now()->subDays(2),
        ]);
        $docWithRevisions->tags()->attach($tags->where('name', 'research')->first()->id);


        // 4. --- A draft document ---
        Document::factory()->create([
            'title' => 'Super Secret Draft (Not Published)',
            'is_draft' => true,
        ]);


        // 5. --- A root-level empty folder ---
        Document::factory()->create([
            'title' => 'Empty Folder',
            'is_folder' => true,
            'content' => null,
        ]);


        // 6. --- A folder with documents inside ---
        $projectFolder = Document::factory()->create([
            'title' => 'Project Alpha',
            'is_folder' => true,
            'is_starred' => true,
            'content' => null,
        ]);

        $docA = Document::factory()->create([
            'title' => 'API Design',
            'parent_id' => $projectFolder->id,
            'order' => 0,
        ]);
        $docA->tags()->attach($tags->whereIn('name', ['laravel', 'project-alpha'])->pluck('id'));

        Document::factory()->create([
            'title' => 'Frontend Components',
            'parent_id' => $projectFolder->id,
            'order' => 1,
        ])->tags()->attach($tags->whereIn('name', ['vue', 'project-alpha'])->pluck('id'));


        // 7. --- A deeply nested folder structure ---
        $researchFolder = Document::factory()->create([
            'title' => 'Market Research',
            'is_folder' => true,
            'content' => null,
            'order' => 1,
        ]);
        $competitorFolder = Document::factory()->create([
            'title' => 'Competitor Analysis',
            'parent_id' => $researchFolder->id,
            'is_folder' => true,
            'content' => null,
        ]);
        Document::factory()->create([
            'title' => 'Analysis of Competitor X',
            'parent_id' => $competitorFolder->id,
        ])->tags()->attach($tags->where('name', 'research')->first()->id);

        Document::factory()->create([
            'title' => 'SWOT Analysis',
            'parent_id' => $researchFolder->id,
        ]);


        // 8. --- A "soft-deleted" or "trashed" document ---
        Document::factory()->create([
            'title' => 'This document is in the trash',
            'deleted_at' => now(),
        ]);


        // 9. --- A folder in the trash with content that should also be "trashed" ---
        $trashedFolder = Document::factory()->create([
            'title' => 'Trashed Project Folder',
            'is_folder' => true,
            'deleted_at' => now(),
        ]);
        Document::factory()->create([
            'title' => 'Old plans (should be invisible)',
            'parent_id' => $trashedFolder->id,
        ]);


        // 10. --- A document that acts as an external link/bookmark ---
        Document::factory()->create([
            'title' => 'Official Laravel Documentation',
            'url' => 'https://laravel.com/docs',
            'content' => 'A handy link to the official docs.',
        ]);
    }
}