<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SqlController extends Controller
{
    public function execute(Request $request)
    {
        $validated = $request->validate([
            'query' => 'required|string|max:5000',
        ]);

        $query = trim($validated['query']);

        if (stripos($query, 'select') !== 0) {
            return response()->json([
                'error' => 'Query must start with SELECT.',
            ], 400);
        }

        try {
            $results = DB::select($query);

            $resultsArray = array_map(function($row) {
                return (array) $row;
            }, $results);

            $headers = !empty($resultsArray) ? array_keys($resultsArray[0]) : [];

            return response()->json([
                'headers' => $headers,
                'data' => $resultsArray,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
