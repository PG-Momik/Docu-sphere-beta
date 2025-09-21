<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection; // <-- Make sure this is imported
use PDO;

class StatsController extends Controller
{
    /**
     * Data for the creation timeline chart.
     */
    public function creationTimeline(Request $request)
    {
        $groupBy = $request->input('groupBy', 'month');
        $dateFormat = "'%Y-%m'";
        $timePeriod = "'-1 year'";

        if ($groupBy === 'day') {
            $dateFormat = "'%Y-%m-%d'";
            $timePeriod = "'-30 days'";
        } elseif ($groupBy === 'week') {
            $dateFormat = "'%Y-%W'";
            $timePeriod = "'-6 months'";
        }

        $query = "
            SELECT
                strftime({$dateFormat}, created_at) as date,
                COUNT(*) as count
            FROM documents
            WHERE created_at >= date('now', {$timePeriod}) AND deleted_at IS NULL
            GROUP BY date
            ORDER BY date ASC
        ";

        return $this->executeQueryAndFormat($query);
    }

    /**
     * Data for the content breakdown pie chart (Files vs. Folders).
     */
    public function contentBreakdown()
    {
        $query = "
            SELECT
                CASE WHEN is_folder = 1 THEN 'Folders' ELSE 'Documents' END as type,
                COUNT(*) as count
            FROM documents
            WHERE deleted_at IS NULL
            GROUP BY type
        ";

        return $this->executeQueryAndFormat($query);
    }

    /**
     * Data for the bar chart showing document count per top-level folder.
     */
    public function folderContentCount()
    {
        $topLevelFolders = Document::whereNull('parent_id')
            ->where('is_folder', true)
            ->with('recursiveChildren')
            ->get();

        $folderData = $topLevelFolders->map(function ($folder) {
            return (object) [
                'title' => $folder->title,
                'doc_count' => $this->countDocumentsInCollection($folder->recursiveChildren),
            ];
        })
            ->sortByDesc('doc_count')
            ->take(10)
            ->values();

        $displayQuery = "SELECT folder.title, COUNT(descendants.id) as doc_count FROM documents AS folder ...";

        return response()->json([
            'query' => $this->formatSql($displayQuery),
            'data' => [
                'headers' => ['title', 'doc_count'],
                'data' => $folderData,
            ],
        ]);
    }

    /**
     * A private, recursive helper to count non-folder documents in a collection.
     */
    private function countDocumentsInCollection(Collection $documents): int
    {
        $count = 0;
        foreach ($documents as $document) {
            if (!$document->is_folder) {
                $count++;
            }
            // Check if the recursive relationship is loaded and not empty
            if ($document->relationLoaded('recursiveChildren') && $document->recursiveChildren->isNotEmpty()) {
                $count += $this->countDocumentsInCollection($document->recursiveChildren);
            }
        }
        return $count;
    }

    /**
     * A private helper to execute a query and format the response consistently.
     */
    private function executeQueryAndFormat(string $query)
    {
        try {
            $pdo = DB::connection()->getPdo();
            $statement = $pdo->prepare($query);
            $statement->execute();

            $results = $statement->fetchAll(PDO::FETCH_ASSOC);

            $headers = !empty($results) ? array_keys($results[0]) : [];

            return response()->json([
                'query' => $this->formatSql($query),
                'data' => [
                    'headers' => $headers,
                    'data' => $results,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Database query failed.'], 500);
        }
    }

    private function formatSql(string $query): string
    {
        return trim(preg_replace('/\s+/', ' ', $query));
    }
}