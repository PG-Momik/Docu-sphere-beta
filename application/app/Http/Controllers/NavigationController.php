<?php
namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Collection;
use Inertia\Inertia;

class NavigationController extends Controller
{
    public function getMenuStructure()
    {
        $documents = Document::with([
            'children' => function ($query) {
                $query->orderBy('order');
            }
        ])->whereNull('parent_id')
          ->orderBy('order')
          ->get();

        // Transform the fetched documents into the MenuOption structure required by Vue
        $menuOptions = $this->buildMenuTree($documents);

        // Pass menuOptions and potentially other data like draftCount
        return Inertia::render(
            'AppLayout', [
                'menuOptions' => $menuOptions,
                'draftCount'  => Document::where('is_draft', true)->count(),
            ]
        );
    }

    /**
     * Recursively build the menu tree from a collection of documents.
     * Also adds parentKey, which is crucial for NTree's D&D and our frontend logic.
     */
    protected function buildMenuTree(Collection $documents, string $parentKey = null): array
    {
        $menuItems = [];

        foreach ($documents as $document) {
            if ($document->trashed() || $document->disabled) {
                continue;
            }

            $menuItem = [
                'label' => $document->title,
                'key' => (string)$document->id, // Use ID as key for NTree
                'parentKey' => $parentKey, // Add parentKey
                'order' => $document->order, // Keep order if needed for reordering logic
            ];

            // Assign icon and type based on document properties
            if ($document->is_folder) {
                $menuItem['icon'] = 'FolderIcon'; // Identifier for Vue to map to imported icon
                $menuItem['type'] = 'folder';
            } elseif ($document->url) { // Special views with URLs
                $menuItem['url'] = $document->url;
                // Map URLs to specific icon identifiers
                if ($document->url === '/dashboard/recent') {
                    $menuItem['icon'] = 'RecentIcon';
                } elseif ($document->url === '/dashboard/drafts') {
                    $menuItem['icon'] = 'DraftIcon';
                } elseif ($document->url === '/tags') {
                    $menuItem['icon'] = 'TagsIcon';
                } elseif ($document->url === '/settings') {
                    $menuItem['icon'] = 'SettingsIcon';
                } elseif ($document->url === '/trash') {
                    $menuItem['icon'] = 'TrashIcon';
                } else {
                    $menuItem['icon'] = 'DocumentIcon';
                }
                $menuItem['type'] = 'special-view';
            } else { // Regular document
                $menuItem['icon'] = 'DocumentIcon';
                $menuItem['type'] = 'document';
            }

            if ($document->disabled) {
                $menuItem['disabled'] = true;
            }

            if ($document->is_draft && $document->id === 123) {
                $menuItem['badge'] = 3;
            }

            if ($document->children && $document->children->isNotEmpty()) {
                $menuItem['children'] = $this->buildMenuTree($document->children, $document->key);
            }

            $menuItems[] = $menuItem;
        }

        usort($menuItems, function ($a, $b) {
            if ($a['order'] !== $b['order']) {
                return $a['order'] <=> $b['order'];
            }
            // Fallback to natural sort by label if order is the same
            return strnatcmp($a['label'], $b['label']);
        });

        return $menuItems;
    }
}