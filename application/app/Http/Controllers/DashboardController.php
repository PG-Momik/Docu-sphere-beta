<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Tag;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // For a single-user app, we can fake the user for starred items
        $user = null;

        // 1. Get the 4 most recently viewed documents for "Jump Back In"
        $recentDocuments = Document::documents()
            ->whereNotNull('last_opened_at')
            ->orderByDesc('last_opened_at')
            ->take(4)
            ->get(['id', 'title', 'last_opened_at', 'updated_at']);

        $recentDocuments->each(function ($doc) {
            $doc->load('parent'); // Load immediate parent for context
            if ($doc->parent) {
                $doc->parent_path = $doc->parent->title;
            } else {
                $doc->parent_path = 'Root';
            }
        });

        // 2. Get up to 5 starred items (both files and folders)
        // NOTE: This part will fully work once you implement the user-specific starring
        $starredItems = Document::query()
            // ->where('is_starred', true) // Your current temporary solution
            // ->whereHas('users', fn($q) => $q->where('user_id', $user->id)->where('is_starred', true)) // The real solution
            ->take(5)
            ->get(['id', 'title', 'is_folder']);


        return Inertia::render('Dashboard/Index', [
            'recentDocuments' => $recentDocuments->map(fn($doc) => [
                'id' => $doc->id,
                'title' => $doc->title,
                'parent_path' => $doc->parent_path,
                'updated_at_for_humans' => $doc->updated_at?->diffForHumans(),
            ]),
            'starredItems' => $starredItems,
        ]);
    }


    // In app/Http/Controllers/DashboardController.php

    public function recent()
    {
        // 1. Get the 20 most recent documents.
        $recentDocuments = Document::documents()->whereNotNull('last_opened_at')->orderByDesc('last_opened_at')->take(
                20
            )->get();

        // 2. Eager-load ancestors efficiently.
        $recentDocuments->load('parent.parent.parent.parent');

        // 3. Compute the PARENT PATH for each document.
        $recentDocuments->each(function ($doc) {
            $pathParts     = collect();
            $currentParent = $doc->parent; // Start with the immediate parent

            while ($currentParent) {
                $pathParts->prepend($currentParent->title);
                $currentParent = $currentParent->parent;
            }

            if ($pathParts->isEmpty()) {
                $doc->parent_path = 'Root'; // Explicitly handle the root case
            } else {
                $doc->parent_path = $pathParts->implode(' / ');
            }
        });

        return Inertia::render('Dashboard/Recent', [
            'documents' => $recentDocuments->map(fn($doc) => [
                'id'                        => $doc->id,
                'title'                     => $doc->title,
                'parent_path'               => $doc->parent_path,
                'last_opened_at_for_humans' => $doc->last_opened_at_for_humans,
                'created_at'     => $doc->created_at ? $doc->created_at->format('Y-m-d') : null,
            ]),
        ]);
    }

}