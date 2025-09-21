<?php

namespace App\Http\Middleware;

use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            // Example shared data from default Laravel install
            'auth' => function () use ($request) {
                return [
                    'user' => $request->user() ? [
                        'id' => $request->user()->id,
                        'name' => $request->user()->name,
                        'email' => $request->user()->email,
                    ] : null,
                ];
            },
            // Our custom shared data
            'draftCount' => fn() => Document::drafts()->count(),
            'documentTree' => function () {
                $documents = Document::query()
                    ->orderBy('order')
                    ->get();

                // Build the tree structure
                $tree = [];
                $documentsById = $documents->keyBy('id');

                foreach ($documents as $document) {
                    if ($document->parent_id && $documentsById->has($document->parent_id)) {
                        $parent = $documentsById[$document->parent_id];
                        if (!isset($parent->children)) {
                            $parent->children = [];
                        }
                        $parent->children[] = $document;
                    } elseif (!$document->parent_id) {
                        $tree[] = $document;
                    }
                }
                return $tree;
            },
        ]);
    }
}
