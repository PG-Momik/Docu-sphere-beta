<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Menu;
use App\Models\Tag;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $documents = Document::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->orderBy('order');
            }])
            ->orderBy('order')
            ->get();

        $tags = Tag::withCount('documents')->get();

        return Inertia::render('Dashboard/Index', [
            'documents'  => $documents,
            'tags'       => $tags,
            'draftCount' => Document::where('is_draft', true)->count()
        ]);
    }
}