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

    // app/Http/Controllers/DocumentController.php

    public function show(Document $document)
    {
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


    public function create()
    {
        return Inertia::render('Documents/Create');
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'parent_id' => 'nullable|exists:documents,id',
            'is_folder' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $document = Document::create($validator->validated());

        // Create initial revision for documents (not folders)
        if (!$document->is_folder) {
            $document->revisions()->create([
                'content' => $document->content,
                'version_name' => 'Initial version',
            ]);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document created successfully.');
    }

    // In DocumentController.php
    public function update(Request $request, Document $document)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'nullable|string',
        ]);

        // --- THE FIX IS HERE ---
        // Check if the 'content' key exists in the validated data.
        if (array_key_exists('content', $validated)) {
            // Get the new content, defaulting null to an empty string for comparison.
            $newContent = $validated['content'] ?? '';

            // Only create a revision if the content has actually changed AND is not empty.
            // This prevents creating useless, empty revisions.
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
        // Use soft delete if enabled
        $document->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Document moved to trash.');
    }

    public function restoreRevision(Document $document, DocumentRevision $revision)
    {
        // Create a revision of the current state before reverting
        $document->revisions()->create([
            'content' => $document->content,
            'version_name' => 'Pre-revert backup ' . now()->format('Y-m-d H:i:s'),
        ]);

        // Revert to the selected revision
        $document->update([
            'content' => $revision->content
        ]);

        return redirect()->back()->with('success', 'Document reverted to previous version.');
    }
}