<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DocumentController extends Controller
{
    public function show(Document $document)
    {
        // Load document with its relations
        $document->load('revisions', 'tags', 'parent', 'children');

        return Inertia::render('Documents/Show', [
            'document' => $document,
        ]);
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

    public function update(Request $request, Document $document)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'content' => 'nullable|string',
            'parent_id' => 'nullable|exists:documents,id',
            'is_draft' => 'boolean',
            'is_starred' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Create revision if content changed
        if ($request->has('content') && $request->content !== $document->content) {
            $document->revisions()->create([
                'content' => $document->content,
                'version_name' => 'Auto-save ' . now()->format('Y-m-d H:i:s'),
            ]);
        }

        $document->update($validator->validated());

        return redirect()->back()->with('success', 'Document updated successfully.');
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