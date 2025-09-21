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

    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'title'   => 'sometimes|required|string|max:255',
            'content' => 'nullable|string',
        ]);

        // --- THE NEW, CORRECT LOGIC STARTS HERE ---

        // Check if 'content' was part of the request.
        if (array_key_exists('content', $validated)) {
            $newContent = $validated['content'] ?? '';

            // 1. Get the content of the most recent revision.
            $latestRevisionContent = $document->revisions()->latest()->first()?->content;

            // 2. Only create a new revision if the new content is different
            //    from the content of the LAST SAVED REVISION.
            if ($newContent !== ($latestRevisionContent ?? '')) {
                $document->revisions()->create([
                    'content'      => $newContent,
                    'version_name' => 'Auto-save ' . now()->toDateTimeString(),
                ]);
            }
        }

        // --- END OF NEW LOGIC ---

        // Update the main document record. This always happens on every save.
        $document->update($validated);

        // Redirect back to refresh props (like the updated_at timestamp).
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
        if ($document->content !== $revision->content) {
            $document->revisions()->create([
                'content' => $document->content,
                'version_name' => 'Backup before restoring revision #' . $revision->id,
            ]);
        }

        $document->update([
            'content' => $revision->content,
        ]);

        $document->revisions()->create([
            'content' => $revision->content,
            'version_name' => 'Restored from revision #' . $revision->id,
        ]);

        return redirect()->back()->with('success', 'Document restored to a previous version.');
    }

    public function syncTags(Request $request, int $document_id)
    {
        // 1. Find the document using the ID from the URL. Abort if not found.
        $document = Document::findOrFail($document_id);

        // 2. Validate the incoming tag IDs from the request body.
        $validated = $request->validate([
            'tag_ids' => 'present|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        // 3. Perform the sync. This is now guaranteed to have a valid document.
        $document->tags()->sync($validated['tag_ids']);

        // 4. Return the updated list of tags for the document.
        // This is the key for non-optimistic UI updates.
        return redirect()->back()->with('success', 'Tags updated.');
    }

}