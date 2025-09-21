<?php

namespace App\Observers;

use App\Models\Document;

class DocumentObserver
{
    /**
     * Handle the Document "deleting" event.
     * This fires just before a soft-delete happens.
     */
    public function deleting(Document $document): void
    {
        if ($document->is_folder) {
            foreach ($document->children as $child) {
                $child->delete();
            }
        }
    }

    /**
     * Handle the Document "restoring" event.
     * This fires just before an item is restored.
     */
    public function restoring(Document $document): void
    {
        if ($document->parent_id && $document->parent()->onlyTrashed()->exists()) {
            $document->parent()->onlyTrashed()->first()->restore();
        }
    }

    /**
     * Handle the Document "force deleting" event.
     */
    public function forceDeleting(Document $document): void
    {
        if ($document->is_folder) {
            foreach ($document->children()->withTrashed()->get() as $child) {
                $child->forceDelete();
            }
        }
    }
}