<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Dispute;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan ringkasan statistik, hal yang menunggu tindakan, dan tren laporan.
     */
    public function index(): View
    {
        $trend = $this->monthlyTrend();

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'lost' => Item::where('type', 'lost')->count(),
                'found' => Item::where('type', 'found')->count(),
                'returned' => Item::where('status', 'returned')->count(),
                'claims_pending' => Claim::where('status', 'pending')->count(),
                'claims_approved' => Claim::where('status', 'approved')->count(),
                'disputes_open' => Dispute::where('status', 'open')->count(),
            ],
            'comparisons' => [
                'lost' => $this->comparePeriod(Item::where('type', 'lost')),
                'found' => $this->comparePeriod(Item::where('type', 'found')),
                'returned' => $this->comparePeriod(Item::where('status', 'returned')),
                'claims_pending' => $this->comparePeriod(Claim::where('status', 'pending')),
                'claims_approved' => $this->comparePeriod(Claim::where('status', 'approved')),
                'disputes_open' => $this->comparePeriod(Dispute::where('status', 'open')),
            ],
            'pendingClaims' => Claim::query()
                ->with(['foundItem', 'claimant'])
                ->where('status', 'pending')
                ->latest()
                ->limit(5)
                ->get(),
            'openDisputes' => Dispute::query()
                ->with(['claim.foundItem', 'reportedBy'])
                ->where('status', 'open')
                ->latest()
                ->limit(5)
                ->get(),
            'activities' => $this->activities(),
            'trend' => $trend,
            'trendRange' => $trend[0]['full_label'].' – '.$trend[count($trend) - 1]['full_label'],
            'statusCounts' => Item::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->map(fn ($total) => (int) $total),
        ]);
    }

    /**
     * Bandingkan jumlah entitas 30 hari terakhir dengan 30 hari sebelumnya.
     *
     * @return array{current: int, previous: int, delta: int, direction: string}
     */
    private function comparePeriod(Builder $query, string $column = 'created_at'): array
    {
        $now = now();
        $thirtyDaysAgo = $now->copy()->subDays(30);
        $sixtyDaysAgo = $now->copy()->subDays(60);

        $current = (clone $query)->where($column, '>=', $thirtyDaysAgo)->count();
        $previous = (clone $query)
            ->where($column, '>=', $sixtyDaysAgo)
            ->where($column, '<', $thirtyDaysAgo)
            ->count();

        if ($previous === 0) {
            $delta = $current > 0 ? 100 : 0;
        } else {
            $delta = (int) round((($current - $previous) / $previous) * 100);
        }

        $direction = match (true) {
            $delta > 0 => 'up',
            $delta < 0 => 'down',
            default => 'flat',
        };

        return [
            'current' => $current,
            'previous' => $previous,
            'delta' => $delta,
            'direction' => $direction,
        ];
    }

    /**
     * Gabungkan entitas terbaru dari laporan, klaim, dan banding.
     *
     * @return Collection<int, array{type: string, title: string, subtitle: string, at: Carbon}>
     */
    private function activities(): Collection
    {
        $items = Item::with('user')->latest()->limit(5)->get()
            ->map(fn (Item $item) => [
                'type' => $item->type,
                'title' => $item->title,
                'subtitle' => 'oleh '.($item->user?->name ?? 'Pengguna'),
                'at' => $item->created_at,
            ]);

        $claims = Claim::with(['foundItem', 'claimant'])->latest()->limit(5)->get()
            ->map(fn (Claim $claim) => [
                'type' => 'claim',
                'title' => $claim->foundItem?->title ?? 'Barang temuan',
                'subtitle' => 'Klaim oleh '.($claim->claimant?->name ?? 'Pengguna'),
                'at' => $claim->created_at,
            ]);

        $disputes = Dispute::with(['claim.foundItem', 'reportedBy'])->latest()->limit(5)->get()
            ->map(fn (Dispute $dispute) => [
                'type' => 'dispute',
                'title' => $dispute->claim?->foundItem?->title ?? 'Barang temuan',
                'subtitle' => 'Banding oleh '.($dispute->reportedBy?->name ?? 'Pengguna'),
                'at' => $dispute->created_at,
            ]);

        return $items->concat($claims)->concat($disputes)
            ->sortByDesc(fn (array $activity) => $activity['at']->timestamp)
            ->take(8)
            ->values();
    }

    /**
     * Hitung jumlah laporan per bulan selama enam bulan terakhir.
     *
     * @return list<array{label: string, full_label: string, count: int, lost: int, found: int}>
     */
    private function monthlyTrend(): array
    {
        $start = now()->startOfMonth()->subMonths(5);

        $items = Item::query()
            ->where('created_at', '>=', $start)
            ->get(['type', 'created_at'])
            ->groupBy(fn (Item $item) => $item->created_at->format('Y-m'));

        return collect(range(5, 0))
            ->map(fn (int $offset) => now()->startOfMonth()->subMonths($offset))
            ->map(function (Carbon $month) use ($items): array {
                $group = $items->get($month->format('Y-m'), collect());
                $lost = $group->where('type', 'lost')->count();
                $found = $group->where('type', 'found')->count();

                return [
                    'label' => $month->locale('id')->translatedFormat('M'),
                    'full_label' => $month->locale('id')->translatedFormat('M Y'),
                    'count' => $group->count(),
                    'lost' => $lost,
                    'found' => $found,
                ];
            })
            ->all();
    }
}
