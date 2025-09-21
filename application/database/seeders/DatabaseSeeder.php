<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentRevision;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create or get users
        $users = User::all();

        if ($users->isEmpty()) {
            $users = User::factory()->count(5)->create();
        }

        $tags = [
            ['name' => 'Important', 'color' => '#dc3545'],
            ['name' => 'Final', 'color' => '#28a745'],
            ['name' => 'Research', 'color' => '#17a2b8'],
            ['name' => 'Personal', 'color' => '#6f42c1'],
            ['name' => 'Work', 'color' => '#007bff'],
        ];

        foreach ($tags as $tagData) {
            Tag::create($tagData);
        }

        $tagModels = Tag::all();

        $rootFolders = [
            ['title' => 'Personal Documents', 'is_folder' => true, 'order' => 0],
            ['title' => 'Work Projects', 'is_folder' => true, 'order' => 1],
        ];

        $createdFolders = [];
        foreach ($rootFolders as $folderData) {
            $folder = Document::create($folderData);
            $createdFolders[$folder->title] = $folder;
        }

        $nestedFolders = [
            [
                'title' => 'Financial',
                'is_folder' => true,
                'parent_id' => $createdFolders['Personal Documents']->id,
                'order' => 0
            ],
            [
                'title' => 'Health',
                'is_folder' => true,
                'parent_id' => $createdFolders['Personal Documents']->id,
                'order' => 1
            ],
        ];

        foreach ($nestedFolders as $folderData) {
            $folder = Document::create($folderData);
            $createdFolders[$folder->title] = $folder;
        }

        // Create various types of documents
        $documents = [
            [
                'title' => 'System Overview',
                'content' => 'Overview of the document management system features.',
                'order' => 0,
                'is_folder' => false,
                'is_draft' => true,
            ],
            [
                'title' => 'Budget 2024',
                'content' => 'Personal budget planning for 2024.',
                'parent_id' => $createdFolders['Financial']->id,
                'order' => 0,
                'is_folder' => false,
            ],
            [
                'title' => 'Tax Documents',
                'content' => 'Collection of tax-related documents.',
                'parent_id' => $createdFolders['Financial']->id,
                'order' => 1,
                'is_folder' => false,
                'is_starred' => true,
            ],
            [
                'title' => 'Medical History',
                'content' => 'Personal medical history record.',
                'parent_id' => $createdFolders['Health']->id,
                'order' => 0,
                'is_folder' => false,
            ],
        ];

        $createdDocuments = [];
        foreach ($documents as $documentData) {
            $document = Document::create($documentData);
            $createdDocuments[$document->title] = $document;

            // Add random last opened date to some documents
            if (rand(0, 1)) {
                $document->update([
                    'last_opened_at' => now()->subDays(rand(1, 60))
                ]);
            }
        }

        // Create multiple revisions for some documents
        $revisionContents = [
            'Initial draft version',
            'Revised after feedback from team',
            'Final version after review',
            'Updated with new data',
            'Corrected typos and formatting',
        ];

        foreach ($createdDocuments as $document) {
            if (!$document->is_folder) {
                $numRevisions = rand(1, 4);

                for ($i = 1; $i <= $numRevisions; $i++) {
                    DocumentRevision::create([
                        'document_id' => $document->id,
                        'content' => "Revision $i: " . $revisionContents[array_rand($revisionContents)],
                        'version_name' => "v$i." . rand(0, 9),
                        'created_at' => now()->subDays($numRevisions - $i),
                        'updated_at' => now()->subDays($numRevisions - $i),
                    ]);
                }
            }
        }

        // Attach tags to documents
        foreach ($createdDocuments as $document) {
            if (!$document->is_folder) {
                $numTags = rand(0, 3);
                $selectedTags = $tagModels->random($numTags);

                foreach ($selectedTags as $tag) {
                    // Avoid duplicate entries
                    if (!$document->tags->contains($tag->id)) {
                        $document->tags()->attach($tag->id);
                    }
                }
            }
        }

        // Also attach tags to some folders
        // Use only the available tags (we have 5, so indices 0-4)
        $folderTags = [$tagModels[3], $tagModels[4]]; // Personal and Work tags

        foreach ($createdFolders as $folder) {
            if (rand(0, 1)) {
                $tag = $folderTags[array_rand($folderTags)];
                if (!$folder->tags->contains($tag->id)) {
                    $folder->tags()->attach($tag->id);
                }
            }
        }

        // Create document-user relationships
        foreach ($users as $user) {
            $documentsToStar = collect($createdDocuments)
                ->where('is_folder', false)
                ->random(rand(2, min(4, count($createdDocuments)))); // Ensure we don't try to get more than available

            foreach ($documentsToStar as $document) {
                // Check if relationship already exists
                $existing = DB::table('document_user')
                    ->where('user_id', $user->id)
                    ->where('document_id', $document->id)
                    ->first();

                if (!$existing) {
                    DB::table('document_user')->insert([
                        'user_id' => $user->id,
                        'document_id' => $document->id,
                        'is_starred' => (bool) rand(0, 1),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Soft delete some documents for testing (ensure we have documents to delete)
        $deletableDocuments = collect($createdDocuments)
            ->where('is_folder', false)
            ->all();

        if (count($deletableDocuments) > 0) {
            $documentsToDelete = collect($deletableDocuments)
                ->random(min(3, count($deletableDocuments)));

            foreach ($documentsToDelete as $document) {
                $document->delete();
            }
        }
    }
}