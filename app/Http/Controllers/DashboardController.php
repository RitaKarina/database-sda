<?php

namespace App\Http\Controllers;

use App\Models\Bendungan;
use App\Models\DaerahIrigasi;
use App\Models\Embung;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    private const CONDITION_CATEGORIES = [
        'Baik',
        'Rusak Ringan',
        'Rusak Sedang',
        'Rusak Berat',
    ];

    public function index(): View
    {
        $totalIrigasi = DaerahIrigasi::count();
        $totalEmbung = Embung::count();
        $totalBendungan = Bendungan::count();
        $publicationSummaries = [
            'Daerah Irigasi' => $this->publicationSummary(DaerahIrigasi::class),
            'Embung' => $this->publicationSummary(Embung::class),
            'Bendungan' => $this->publicationSummary(Bendungan::class),
        ];

        return view('dashboard', compact(
            'totalIrigasi',
            'totalEmbung',
            'totalBendungan',
            'publicationSummaries',
        ));
    }

    public function conditionSummary(): JsonResponse
    {
        $conditionTotals = array_fill_keys(self::CONDITION_CATEGORIES, 0);

        foreach ([Embung::class, Bendungan::class] as $modelClass) {
            $counts = $modelClass::query()
                ->where('status_publikasi', 'publik')
                ->whereIn('kondisi', self::CONDITION_CATEGORIES)
                ->selectRaw('kondisi, COUNT(*) as jumlah')
                ->groupBy('kondisi')
                ->pluck('jumlah', 'kondisi');

            foreach ($counts as $condition => $count) {
                $conditionTotals[$condition] += (int) $count;
            }
        }

        return response()->json([
            'labels' => array_keys($conditionTotals),
            'values' => array_values($conditionTotals),
        ]);
    }

    /**
     * @return array{total: int, published: int, draft: int}
     */
    private function publicationSummary(string $modelClass): array
    {
        $counts = $modelClass::query()
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN status_publikasi = ? THEN 1 ELSE 0 END) AS published', ['publik'])
            ->selectRaw('SUM(CASE WHEN status_publikasi = ? THEN 1 ELSE 0 END) AS draft', ['draft'])
            ->first();

        return [
            'total' => (int) $counts->total,
            'published' => (int) $counts->published,
            'draft' => (int) $counts->draft,
        ];
    }
}
