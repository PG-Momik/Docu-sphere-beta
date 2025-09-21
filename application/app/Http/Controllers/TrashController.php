<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Inertia\Inertia;

class TrashController extends Controller
{
// In app/Http/Controllers/TrashController.php

// In app/Http/Controllers/TrashController.php

    public function index()
    {
        // 1. Get the top-level trashed items.
        $trashedItems = Document::onlyTrashed()->where(function ($query) {
                $query->whereNull('parent_id')->orWhereHas('parent', fn($q) => $q->whereNull('deleted_at'));
            })->orderByDesc('deleted_at')->get();

        // 2. Eager-load all ancestors efficiently.
        $trashedItems->load('parent.parent.parent.parent');

        // 3. Compute the PARENT PATH for each item.
        $trashedItems->each(function ($item) {
            $pathParts     = collect();
            $currentParent = $item->parent; // Start with the immediate parent

            while ($currentParent) {
                $pathParts->prepend($currentParent->title);
                $currentParent = $currentParent->parent;
            }

            if ($pathParts->isEmpty()) {
                $item->parent_path = 'Root';
            } else {
                $item->parent_path = $pathParts->implode(' / ');
            }
        });

        return Inertia::render('Trash/Index', [
            'items' => $trashedItems->map(fn($item) => [
                'id'          => $item->id,
                'title'       => $item->title,
                'is_folder'   => $item->is_folder,
                'deleted_at'  => $item->deleted_at,
                'parent_path' => $item->parent_path,
            ]),
        ]);
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $document = Document::onlyTrashed()->findOrFail($id);
        $document->restore();

        return redirect()->back()->with('success', 'Item restored.');
    }

    /**
     * Permanently remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $document = Document::onlyTrashed()->findOrFail($id);
        $document->forceDelete();

        return redirect()->back()->with('success', 'Item permanently deleted.');
    }
}