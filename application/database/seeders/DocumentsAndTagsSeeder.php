<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document; // Assuming your model is named Document
use App\Models\DocumentRevision; // Assuming your model is named DocumentRevision
use App\Models\Tag; // Assuming your model is named Tag
use Illuminate\Support\Str; // For generating random strings

class DocumentsAndTagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data if needed (be cautious with this in production)
        // DocumentRevision::truncate();
        // DocumentTag::truncate();
        // Tag::truncate();
        // Document::truncate();

        // 1. Create some Tags
        $tags = Tag::factory()->count(5)->create();

        // Assign some default colors or create specific tags
        $tags[0]->update(['name' => 'Bug', 'color' => '#e53935']); // Red
        $tags[1]->update(['name' => 'Feature', 'color' => '#4CAF50']); // Green
        $tags[2]->update(['name' => 'Documentation', 'color' => '#2196F3']); // Blue
        $tags[3]->update(['name' => 'UI/UX', 'color' => '#FFC107']); // Amber
        $tags[4]->update(['name' => 'Refactor', 'color' => '#9C27B0']); // Purple

        $techTag = Tag::create(['name' => 'Tech Debt', 'color' => '#FF9800']); // Orange
        $gitTag = Tag::create(['name' => 'Git', 'color' => '#f15a24']); // Git orange

        $allTags = Tag::all(); // Get all tags for assignment

        // 2. Create Top-Level Documents/Folders
        $docRoot = Document::create([
            'title' => 'DocuSphere Projects',
            'is_folder' => true,
            'order' => 0,
        ]);

        $companyKB = Document::create([
            'title' => 'Company Knowledge Base',
            'is_folder' => true,
            'order' => 1,
        ]);

        // 3. Create Nested Documents and Revisions

        // Project Phoenix (Active)
        $projectPhoenix = Document::create([
            'title' => 'Project Phoenix (Active)',
            'parent_id' => $docRoot->id,
            'is_folder' => true,
            'order' => 0,
        ]);

        $phoenixRequirements = Document::create([
            'title' => 'Requirements', 'parent_id' => $projectPhoenix->id, 'is_folder' => true, 'order' => 0,
            'content' => '# Project Phoenix Requirements\n\nThis section details all requirements for Project Phoenix.',
        ]);
        DocumentRevision::create(['document_id' => $phoenixRequirements->id, 'content' => '# Project Phoenix Requirements\n\nThis section details all requirements for Project Phoenix. Initial draft.', 'version_name' => 'Initial Draft']);
        $phoenixRequirements->tags()->attach([$tags[1]->id, $tags[3]->id]); // Feature, UI/UX

        $phoenixBackend = Document::create([
            'title' => 'Backend Architecture', 'parent_id' => $projectPhoenix->id, 'is_folder' => true, 'order' => 1,
            'content' => '## Backend Architecture Overview\n\nThis outlines the backend structure.',
        ]);
        DocumentRevision::create(['document_id' => $phoenixBackend->id, 'content' => '## Backend Architecture Overview\n\nThis outlines the backend structure. Using Monolithic Laravel + SQLite.', 'version_name' => 'Initial Plan']);
        $phoenixBackend->tags()->attach($tags[1]->id); // Feature

        $userStories = Document::create([
            'title' => 'User Stories', 'parent_id' => $phoenixRequirements->id, 'order' => 0,
            'content' => '- As a user, I want to create documents.\n- As a user, I want to see revision history.',
        ]);
        DocumentRevision::create(['document_id' => $userStories->id, 'content' => '- As a user, I want to create documents.\n- As a user, I want to see revision history.\n- As a user, I want to tag documents.', 'version_name' => 'Added Tagging']);
        $userStories->tags()->attach($tags[1]->id); // Feature

        $apiEndpoints = Document::create([
            'title' => 'API Endpoints', 'parent_id' => $projectPhoenix->id, 'order' => 2,
            'content' => "```http\nGET /api/v1/documents\n```",
        ]);
        DocumentRevision::create(['document_id' => $apiEndpoints->id, 'content' => "```http\nGET /api/v1/documents\n```\n\nThis returns a list of documents.", 'version_name' => 'Initial API Spec']);
        $apiEndpoints->tags()->attach($tags[2]->id); // Documentation

        // Project Hydra (Archived)
        $projectHydra = Document::create([
            'title' => 'Project Hydra (Archived)', 'parent_id' => $docRoot->id, 'is_folder' => true, 'order' => 2, 'disabled' => true // Example: disabled
        ]);
        $hydraReport = Document::create([
            'title' => 'Final Report Q2 2024', 'parent_id' => $projectHydra->id, 'order' => 0,
            'content' => 'Final report details for Project Hydra.',
        ]);
        DocumentRevision::create(['document_id' => $hydraReport->id, 'content' => 'Final report details for Project Hydra. Q2 2024.', 'version_name' => 'Final Version']);
        $hydraReport->tags()->attach($tags[3]->id); // UI/UX (just as an example)


        // Company Knowledge Base
        $hrPolicies = Document::create([
            'title' => 'HR Policies', 'parent_id' => $companyKB->id, 'order' => 0,
            'content' => '### Company HR Policies\n\nAll employees must adhere to these policies.',
        ]);
        DocumentRevision::create(['document_id' => $hrPolicies->id, 'content' => '### Company HR Policies\n\nAll employees must adhere to these policies.\nNew policy added: Remote Work.', 'version_name' => 'Added Remote Work Policy']);
        $hrPolicies->tags()->attach($tags[0]->id); // Bug (using as example)

        $itGuides = Document::create([
            'title' => 'IT Support Guides', 'parent_id' => $companyKB->id, 'order' => 1,
            'content' => 'Guides for common IT issues.',
        ]);
        DocumentRevision::create(['document_id' => $itGuides->id, 'content' => 'Guides for common IT issues.\nAdded guide for VPN setup.', 'version_name' => 'VPN Setup Guide Added']);


        // Special Views/Actions (these might not have direct content but are part of navigation)
        // For these, you might not need a 'document' entry if they are just routes,
        // or they could be simple documents with specific types.
        // Let's create them as simple documents for now if they have a URL.
        $allTagsDoc = Document::create([
            'title' => 'All Tags', 'parent_id' => null, 'order' => 3, // Top level for example
            'is_folder' => false, 'url' => '/tags' // Store URL if it's a special view
        ]);
        $allTagsDoc->tags()->attach($techTag->id);

        $trashDoc = Document::create([
            'title' => 'Trash', 'parent_id' => null, 'order' => 4,
            'is_folder' => false, 'url' => '/trash'
        ]);
        $trashDoc->tags()->attach($gitTag->id);

        $settingsDoc = Document::create([
            'title' => 'Settings', 'parent_id' => null, 'order' => 5,
            'is_folder' => false, 'url' => '/settings'
        ]);
    }
}