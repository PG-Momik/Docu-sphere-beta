<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Str;

class DocumentExportController extends Controller
{
    public function show(Document $document)
    {
        $content = "# " . $document->title . "\n\n" . $document->content;

        return response()->json([
            'filename' => Str::slug($document->title) . '.md',
            'content' => $content,
        ]);
    }
}