<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    // In database/seeders/DatabaseSeeder.php

    public function run(): void
    {
        // For a clean slate, it's often best to use migrate:fresh --seed
        Document::query()->delete();
        Tag::query()->delete();

        // --- TAGS ---
        $tagsData = [
            ['name' => 'engineering', 'color' => '#10b981'], ['name' => 'planning', 'color' => '#0ea5e9'],
            ['name' => 'api', 'color' => '#ef4444'], ['name' => 'database', 'color' => '#db2777'],
            ['name' => 'project-atlas', 'color' => '#f59e0b'], ['name' => 'project-borealis', 'color' => '#8b5cf6'],
            ['name' => 'legal', 'color' => '#64748b'], ['name' => 'finance', 'color' => '#14b8a6'],
            ['name' => 'urgent', 'color' => '#dc2626'],
        ];
        foreach ($tagsData as $tag) {
            Tag::factory()->create($tag);
        }
        $tags = Tag::all()->keyBy('name');

        // --- ROOT FOLDERS ---
        $corporateFolder = Document::factory()->create(['title' => 'Corporate Knowledge Base', 'is_folder' => true]);
        $projectsFolder = Document::factory()->create(['title' => 'Active Projects', 'is_folder' => true]);

        // --- DEEPLY NESTED CORPORATE STRUCTURE ---
        $hr = Document::factory()->create(['title' => 'Human Resources', 'parent_id' => $corporateFolder->id, 'is_folder' => true]);
        $finance = Document::factory()->create(['title' => 'Finance', 'parent_id' => $corporateFolder->id, 'is_folder' => true]);
        $legal = Document::factory()->create(['title' => 'Legal', 'parent_id' => $corporateFolder->id, 'is_folder' => true]);

        Document::factory()->create(['title' => 'Onboarding Guide', 'parent_id' => $hr->id, 'content' => '# Welcome to the Team!...']);
        Document::factory()->create(['title' => 'Expense Policy', 'parent_id' => $finance->id, 'content' => '# Q4 Expense Policy...'])->tags()->attach($tags['finance']);
        Document::factory()->create(['title' => 'NDA Template', 'parent_id' => $legal->id, 'content' => '# Non-Disclosure Agreement...'])->tags()->attach($tags['legal']);

        // --- PROJECTS STRUCTURE ---
        $atlas = Document::factory()->create(['title' => 'Project Atlas (API Refactor)', 'parent_id' => $projectsFolder->id, 'is_folder' => true]);
        $borealis = Document::factory()->create(['title' => 'Project Borealis (UI Overhaul)', 'parent_id' => $projectsFolder->id, 'is_folder' => true]);

        // Create the sub-folders
        $atlasPlanning = Document::factory()->create(['title' => 'Initial Planning', 'parent_id' => $atlas->id, 'is_folder' => true]);
        $atlasApi = Document::factory()->create(['title' => 'API Specification', 'parent_id' => $atlas->id, 'is_folder' => true]);
        $borealisDesign = Document::factory()->create(['title' => 'Design Mockups', 'parent_id' => $borealis->id, 'is_folder' => true]);
        $borealisComponents = Document::factory()->create(['title' => 'Component Library', 'parent_id' => $borealis->id, 'is_folder' => true]);

        // --- THE FIX IS HERE: Get a list of all sub-folders we can seed into ---
        $seedableFolders = [
            $atlasPlanning,
            $atlasApi,
            $borealisDesign,
            $borealisComponents,
        ];

        // --- GENERATE A LARGE, VARIED SET OF DOCUMENTS OVER TIME ---
        $markdownSnippets = [
            "## User Authentication\n\n- [x] Implement Passport for OAuth2\n- [ ] Add socialite for Google login",
            "## Database Schema\n\n```sql\nCREATE TABLE users (...);\n```",
            "| Endpoint | Method | Status |\n|---|---|---|\n| `/api/users` | GET | Done |",
            "> **Important:** All breaking changes must be documented in the changelog.",
            "# Meeting Notes\n\nDiscussion about the Q4 roadmap...",
        ];

        $documentCount = 0;
        while ($documentCount < 80) {
            $date = Carbon::now()->subDays(rand(0, 365));

            // Pick a random sub-folder from our explicit list
            $targetFolder = $seedableFolders[array_rand($seedableFolders)];

            $doc = Document::factory()->create([
                'title' => 'Task Briefing ' . fake()->unique()->words(3, true),
                'parent_id' => $targetFolder->id,
                'content' => $markdownSnippets[array_rand($markdownSnippets)],
                'created_at' => $date,
                'updated_at' => $date,
                'last_opened_at' => rand(0, 2) ? $date->addDays(rand(0, 5)) : null,
            ]);

            // Add tags based on project
            $parentProject = $targetFolder->parent;
            $doc->tags()->attach($tags[$parentProject->title === 'Project Atlas (API Refactor)' ? 'project-atlas' : 'project-borealis']);
            if (rand(0, 3) === 0) {
                $doc->tags()->attach($tags['urgent']);
            }

            $documentCount++;
        }

        // --- ADD LOTS OF REVISIONS TO A FEW "HOT" DOCUMENTS ---
        $hotDoc = Document::factory()->create([
            'title' => 'Core Application Logic', 'parent_id' => $atlasApi->id, 'content' => '# v10.0 - Final Version...',
        ]);
        $hotDoc->tags()->attach([$tags['engineering']->id, $tags['api']->id, $tags['project-atlas']->id]);

        for ($i = 9; $i >= 1; $i--) {
            $date = Carbon::now()->subWeeks($i);
            $hotDoc->revisions()->create([
                'content' => "# v{$i}.0 - Revision\n\n" . fake()->paragraph,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }

        // --- SOFT DELETE A FOLDER to test trash view ---
        $folderToDelete = Document::factory()->create(['title' => 'Archived Research', 'parent_id' => $corporateFolder->id, 'is_folder' => true]);
        Document::factory()->create(['title' => 'Old Competitor Analysis', 'parent_id' => $folderToDelete->id, 'content' => '# Deprecated']);
        $folderToDelete->delete();
    }
}