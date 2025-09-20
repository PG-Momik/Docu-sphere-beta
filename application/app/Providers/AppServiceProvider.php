<?php

namespace App\Providers;

use App\Models\Document;
use App\Models\Menu;
use App\Models\Tag;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Inertia::share('menuOptionsData', function () {
            $menus = Menu::orderBy('order')->get();

            $buildTree = function ($parentId = null) use (&$buildTree, $menus) {
                return $menus
                    ->where('parent_id', $parentId)
                    ->map(function ($menu) use ($buildTree) {
                        return [
                            'label' => $menu->label,
                            'key'   => $menu->key,
                            'url'   => $menu->url,
                            'icon'  => $menu->icon,
                            'type'  => $menu->type ?? 'item',
                            'children' => $buildTree($menu->id),
                        ];
                    })
                    ->values()
                    ->toArray();
            };

            return $buildTree();
        });

        Inertia::share('draftCount', function () {
            return Document::where('is_draft', true)->count();
        });

        Inertia::share('tags', function () {
            return Tag::withCount('documents')->get();
        });


    }
}
