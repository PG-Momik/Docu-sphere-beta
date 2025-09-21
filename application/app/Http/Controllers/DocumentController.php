<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DocumentController extends Controller
{
    public function index()
    {
        return Inertia::render('Documents/Index', [
            'documents' => Document::whereNull('parent_id')->orderBy('order')->get(),
        ]);
    }

    public function show(Document $document)
    {
        $document->touch('last_opened_at');

        if ($document->is_folder) {
            return Inertia::render('Documents/Index', [
                'folder' => $document->only('id', 'title'),
                'documents' => $document->children()->orderBy('order')->get(),
            ]);
        }

        $document->load(['tags', 'revisions' => fn($q) => $q->latest()]);

        return Inertia::render('Documents/Show', [
            'document' => $document,
            'ancestors' => $document->getAncestors(),
        ]);
    }


    // In app/Http/Controllers/DocumentController.php

    public function create(Request $request)
    {
        // 1. Fetch all folders in a single query.
        $allFolders = Document::folders()->get();

        $foldersById = $allFolders->keyBy('id');

        $foldersWithPaths = $allFolders->map(function ($folder) use ($foldersById) {
            $path = collect();
            $current = $folder;

            while ($current) {
                $path->prepend($current->title);
                $current = $current->parent_id ? $foldersById->get($current->parent_id) : null;
            }

            return [
                'id' => $folder->id,
                'full_path' => $path->implode(' / '),
            ];
        });

        $sortedFolders = $foldersWithPaths->sortBy('full_path')->values();

        return Inertia::render('Documents/Create', [
            'folders' => $sortedFolders,
            'parent_id' => $request->input('parent_id'),
        ]);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:documents,id',
            'is_folder' => 'required|boolean',
        ]);

        $order = Document::where('parent_id', $validated['parent_id'])->count();

        $document = Document::create([
            'title' => $validated['title'],
            'parent_id' => $validated['parent_id'],
            'is_folder' => $validated['is_folder'],
            'is_draft' => !$validated['is_folder'],
            'content' => $validated['is_folder'] ? null : '# ' . $validated['title'],
            'order' => $order,
        ]);

        if (!$document->is_folder) {
            $document->revisions()->create([
                'content' => $document->content,
                'version_name' => 'Initial Version',
            ]);
        }

        return redirect()->route('documents.show', $document->id);
    }

    // In DocumentController.php
    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'nullable|string',
        ]);

        if (array_key_exists('content', $validated)) {
            $newContent = $validated['content'] ?? '';

            if ($newContent !== ($document->content ?? '') && !empty($newContent)) {
                $document->revisions()->create([
                    'content'      => $newContent,
                    'version_name' => 'Auto-save ' . now()->toDateTimeString(),
                ]);
            }
        }

        $document->update($validated);

        return redirect()->back();
    }

    public function destroy(Document $document)
    {
        $document->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Document moved to trash.');
    }

    public function restoreRevision(Request $request, Document $document, DocumentRevision $revision)
    {
        // 1. First, save the CURRENT state of the document as a new revision.
        // This is a crucial safety step to prevent data loss.
        if ($document->content !== $revision->content) {
            $document->revisions()->create([
                'content' => $document->content,
                'version_name' => 'Backup before restoring revision #' . $revision->id,
            ]);
        }

        // 2. Update the main document's content with the content from the old revision.
        $document->update([
            'content' => $revision->content,
        ]);

        // 3. Create another new revision that explicitly marks this restore event.
        $document->revisions()->create([
            'content' => $revision->content,
            'version_name' => 'Restored from revision #' . $revision->id,
        ]);

        // 4. Redirect back to the document page. Inertia will handle the refresh.
        return redirect()->back()->with('success', 'Document restored to a previous version.');
    }

}