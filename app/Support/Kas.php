<?php

namespace App\Support;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Period;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Kas
{
    public static function settings(): Setting
    {
        return Setting::current();
    }

    public static function currentPeriod(?Setting $settings = null): Period
    {
        $settings ??= self::settings();
        $now = Carbon::now();

        return Period::firstOrCreate(
            ['year' => $now->year, 'month' => $now->month],
            ['amount' => $settings->default_amount, 'label' => Fmt::month($now->year, $now->month)],
        );
    }

    private static function statusFor(int $userId, int $periodId, Collection $payments): array
    {
        $mine = $payments
            ->where('user_id', $userId)
            ->where('period_id', $periodId)
            ->sortByDesc('created_at')
            ->values();

        $approved = $mine->firstWhere('status', Payment::STATUS_APPROVED);
        if ($approved) {
            return ['state' => 'approved', 'payment' => $approved];
        }
        $pending = $mine->firstWhere('status', Payment::STATUS_PENDING);
        if ($pending) {
            return ['state' => 'pending', 'payment' => $pending];
        }
        $rejected = $mine->firstWhere('status', Payment::STATUS_REJECTED);
        if ($rejected) {
            return ['state' => 'rejected', 'payment' => $rejected];
        }

        return ['state' => 'none', 'payment' => null];
    }

    public static function dashboard(): array
    {
        $settings = self::settings();
        $period = self::currentPeriod($settings);

        $users = User::query()->orderBy('role')->orderBy('name')->get();
        $payments = Payment::query()->with(['user', 'period'])->orderByDesc('created_at')->get();
        $approvedAll = $payments->where('status', Payment::STATUS_APPROVED);

        $members = $users->map(function (User $u) use ($period, $payments, $approvedAll) {
            $status = self::statusFor($u->id, $period->id, $payments);
            $payment = $status['payment'];

            $paidThisMonth = $payments
                ->where('user_id', $u->id)
                ->where('period_id', $period->id)
                ->where('status', Payment::STATUS_APPROVED)
                ->sum('amount');

            $totalPaidAllTime = $approvedAll->where('user_id', $u->id)->sum('amount');

            return [
                'user' => $u,
                'state' => $status['state'],
                'amount' => $period->amount,
                'payment' => $payment,
                'rejectReason' => $payment?->reject_reason,
                'paidThisMonth' => (int) $paidThisMonth,
                'totalPaidAllTime' => (int) $totalPaidAllTime,
            ];
        });

        $totalCollected = (int) $approvedAll->sum('amount');
        $totalExpenses = (int) Expense::query()->sum('amount');
        $paidCount = $members->where('state', 'approved')->count();
        $outstandingThisMonth = (int) $members->where('state', '!=', 'approved')->sum('amount');
        $pendingCount = $payments->where('status', Payment::STATUS_PENDING)->count();

        $periodById = Period::query()->get()->keyBy('id');
        $chart = [];
        $cursor = Carbon::createFromDate($period->year, $period->month, 1)->startOfMonth();
        for ($i = 5; $i >= 0; $i--) {
            $m = $cursor->copy()->subMonths($i);
            $total = (int) $approvedAll->sum(function (Payment $p) use ($periodById, $m) {
                $per = $periodById->get($p->period_id);

                return $per && $per->year === $m->year && $per->month === $m->month ? $p->amount : 0;
            });
            $chart[] = ['label' => Fmt::monthShort($m->year, $m->month), 'total' => $total];
        }

        return [
            'settings' => $settings,
            'period' => $period,
            'members' => $members->all(),
            'stats' => [
                'totalCollected' => $totalCollected,
                'totalExpenses' => $totalExpenses,
                'balance' => $totalCollected - $totalExpenses,
                'memberCount' => $users->count(),
                'paidCount' => $paidCount,
                'outstandingThisMonth' => $outstandingThisMonth,
                'pendingCount' => $pendingCount,
            ],
            'chart' => $chart,
            'recent' => $payments->take(8)->values()->all(),
            'pending' => $payments->where('status', Payment::STATUS_PENDING)->values()->all(),
            'expenses' => Expense::query()->orderByDesc('date')->orderByDesc('id')->get(),
        ];
    }

    public static function memberCard(User $user, array $dashboard): ?array
    {
        foreach ($dashboard['members'] as $card) {
            if ($card['user']->id === $user->id) {
                return $card;
            }
        }

        return null;
    }

    public static function memberDetail(User $user): array
    {
        $dashboard = self::dashboard();
        $card = self::memberCard($user, $dashboard);
        if (! $card) {
            abort(404);
        }

        $payments = Payment::query()
            ->with(['user', 'period'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();
        $approved = $payments->where('status', Payment::STATUS_APPROVED);

        return [
            'user' => $user,
            'card' => $card,
            'period' => $dashboard['period'],
            'settings' => $dashboard['settings'],
            'payments' => $payments->all(),
            'totalPaid' => (int) $approved->sum('amount'),
            'approvedCount' => $approved->count(),
        ];
    }

    public static function settingsPage(): array
    {
        return [
            'settings' => self::settings(),
            'periods' => Period::query()->orderByDesc('year')->orderByDesc('month')->get(),
            'expenses' => Expense::query()->orderByDesc('date')->orderByDesc('id')->get(),
        ];
    }

    public static function pendingCount(): int
    {
        return Payment::query()->where('status', Payment::STATUS_PENDING)->count();
    }
}
