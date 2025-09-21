<?php

namespace App\Http\Middleware;

use App\Models\Document;
use App\Models\Tag;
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
            'auth'       => fn() => ['user' => $request->user()],
            'draftCount' => fn() => Document::drafts()->count(),

            'documentTree' => function () {
                return Document::whereNull('parent_id')->with('recursiveChildren')->orderBy('order')->get();
            },
            'folderList'   => function () {
                $allFolders  = Document::folders()->get();
                $foldersById = $allFolders->keyBy('id');

                $foldersWithPaths = $allFolders->map(function ($folder) use ($foldersById) {
                    $path    = collect();
                    $current = $folder;
                    while ($current) {
                        $path->prepend($current->title);
                        $current = $current->parent_id ? $foldersById->get($current->parent_id) : null;
                    }
                    return [
                        'id'        => $folder->id,
                        'full_path' => $path->implode(' / '),
                    ];
                });

                return $foldersWithPaths->sortBy('full_path')->values();
            },
            'allTags' => fn() => Tag::query()->orderBy('name')->get(['id', 'name'])
        ]);
    }
}
