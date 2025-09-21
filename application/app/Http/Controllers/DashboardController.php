<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Tag;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $documents = Document::whereNull('parent_id')->with([
            'children' => function ($query) {
                $query->orderBy('order');
            }
        ])->orderBy('order')->get();

        $tags = Tag::withCount('documents')->get();

        return Inertia::render('Dashboard/Index', [
            'documents'  => $documents,
            'tags'       => $tags,
            'draftCount' => Document::where('is_draft', true)->count()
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