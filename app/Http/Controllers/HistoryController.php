<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Period;
use App\Models\User;
use App\Support\Fmt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    private function filtered(Request $request): Builder
    {
        $query = Payment::query()->with(['user', 'period'])->orderByDesc('created_at');

        if ($request->filled('member') && $request->input('member') !== 'all') {
            $query->where('user_id', (int) $request->input('member'));
        }

        if ($request->filled('period') && $request->input('period') !== 'all') {
            $query->where('period_id', (int) $request->input('period'));
        }

        $status = $request->input('status');
        if (in_array($status, [Payment::STATUS_PENDING, Payment::STATUS_APPROVED, Payment::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        }

        $q = trim((string) $request->input('q', ''));
        if ($q !== '') {
            $like = '%'.$q.'%';
            $query->where(function (Builder $sub) use ($like) {
                $sub->whereHas('user', fn (Builder $u) => $u->where('name', 'like', $like))
                    ->orWhere('note', 'like', $like)
                    ->orWhereHas('period', fn (Builder $p) => $p->where('label', 'like', $like));
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $payments = $this->filtered($request)->get();

        $approvedTotal = (int) $payments->where('status', Payment::STATUS_APPROVED)->sum('amount');
        $pendingTotal = $payments->where('status', Payment::STATUS_PENDING)->count();

        $tab = $request->input('tab') === 'pengeluaran' ? 'pengeluaran' : 'setoran';

        $expenseQuery = Expense::query()->orderByDesc('date')->orderByDesc('id');
        $expenseSearch = trim((string) $request->input('eq', ''));
        if ($expenseSearch !== '') {
            $expenseQuery->where('description', 'like', '%'.$expenseSearch.'%');
        }
        $expenses = $expenseQuery->get();

        return view('history.index', [
            'payments' => $payments,
            'members' => User::query()->orderBy('name')->get(),
            'periods' => Period::query()->orderByDesc('year')->orderByDesc('month')->get(),
            'viewer' => $request->user(),
            'approvedTotal' => $approvedTotal,
            'pendingTotal' => $pendingTotal,
            'tab' => $tab,
            'expenses' => $expenses,
            'expenseTotal' => (int) $expenses->sum('amount'),
            'expenseSearch' => $expenseSearch,
            'filters' => [
                'q' => $request->input('q', ''),
                'member' => $request->input('member', 'all'),
                'period' => $request->input('period', 'all'),
                'status' => $request->input('status', 'all'),
            ],
        ]);
    }

    public function export(Request $request)
    {
        $payments = $this->filtered($request)->get();
        $filename = 'riwayat-kas-'.now()->format('Y-m-d').'.xls';

        $approvedTotal = (int) $payments->where('status', Payment::STATUS_APPROVED)->sum('amount');
        $pendingCount = $payments->where('status', Payment::STATUS_PENDING)->count();
        $rejectedCount = $payments->where('status', Payment::STATUS_REJECTED)->count();

        $filters = [];
        $q = trim((string) $request->input('q', ''));
        if ($q !== '') {
            $filters[] = 'Pencarian: '.$q;
        }
        if ($request->filled('member') && $request->input('member') !== 'all') {
            $name = User::query()->whereKey($request->input('member'))->value('name');
            if ($name) {
                $filters[] = 'Anggota: '.$name;
            }
        }
        if ($request->filled('period') && $request->input('period') !== 'all') {
            $label = Period::query()->whereKey($request->input('period'))->value('label');
            if ($label) {
                $filters[] = 'Periode: '.$label;
            }
        }
        $status = $request->input('status');
        if (in_array($status, [Payment::STATUS_PENDING, Payment::STATUS_APPROVED, Payment::STATUS_REJECTED], true)) {
            $filters[] = 'Status: '.$this->statusLabel($status);
        }
        $filterText = count($filters) ? implode(' | ', $filters) : 'Semua data';
        $generatedAt = now()->format('d M Y H:i');

        return response()->streamDownload(function () use ($payments, $approvedTotal, $pendingCount, $rejectedCount, $filterText, $generatedAt) {
            echo "\xEF\xBB\xBF";
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8"><style>';
            echo 'body{font-family:Arial,sans-serif;font-size:11pt;}';
            echo 'table{border-collapse:collapse;width:100%;}';
            echo 'th{background:#4338ca;color:#ffffff;font-weight:bold;padding:8px 10px;border:1px solid #c7d2fe;text-align:left;}';
            echo 'td{padding:7px 10px;border:1px solid #e2e8f0;vertical-align:top;}';
            echo '.num{text-align:right;mso-number-format:"\#\,\#\#0";}';
            echo '.center{text-align:center;}';
            echo '.row-even{background:#f8fafc;}';
            echo '.title{font-size:16pt;font-weight:bold;color:#1e293b;}';
            echo '.meta{color:#475569;font-size:10pt;}';
            echo '.summary-label{font-weight:bold;background:#eef2ff;}';
            echo '.summary-value{font-weight:bold;background:#eef2ff;text-align:right;mso-number-format:"\#\,\#\#0";}';
            echo '.status-approved{color:#047857;font-weight:bold;}';
            echo '.status-pending{color:#b45309;font-weight:bold;}';
            echo '.status-rejected{color:#be123c;font-weight:bold;}';
            echo '</style></head><body>';

            echo '<table>';
            echo '<tr><td colspan="6" class="title">Riwayat Kas Anak Magang</td></tr>';
            echo '<tr><td colspan="6" class="meta">Filter: '.e($filterText).'</td></tr>';
            echo '<tr><td colspan="6" class="meta">Diekspor: '.e($generatedAt).'</td></tr>';
            echo '<tr><td colspan="6"></td></tr>';

            echo '<tr>';
            foreach (['No', 'Tanggal', 'Nama', 'Periode', 'Nominal (Rp)', 'Status', 'Catatan'] as $h) {
                echo '<th>'.e($h).'</th>';
            }
            echo '</tr>';

            $no = 1;
            foreach ($payments as $p) {
                $rowClass = $no % 2 === 0 ? ' class="row-even"' : '';
                $statusClass = match ($p->status) {
                    Payment::STATUS_APPROVED => 'status-approved',
                    Payment::STATUS_PENDING => 'status-pending',
                    Payment::STATUS_REJECTED => 'status-rejected',
                    default => '',
                };
                echo '<tr'.$rowClass.'>';
                echo '<td class="center">'.$no.'</td>';
                echo '<td>'.e(Fmt::date($p->created_at)).'</td>';
                echo '<td>'.e($p->user?->name ?? '-').'</td>';
                echo '<td>'.e($p->period?->label ?? '-').'</td>';
                echo '<td class="num">'.(int) $p->amount.'</td>';
                echo '<td class="'.$statusClass.'">'.e($this->statusLabel($p->status)).'</td>';
                echo '<td>'.e((string) ($p->note ?? '')).'</td>';
                echo '</tr>';
                $no++;
            }

            if ($payments->isEmpty()) {
                echo '<tr><td colspan="7" class="center" style="color:#94a3b8;padding:16px;">Tidak ada data.</td></tr>';
            }

            echo '<tr><td colspan="7"></td></tr>';
            echo '<tr><td colspan="4" class="summary-label">Total disetujui (Lunas)</td><td class="summary-value">'.$approvedTotal.'</td><td colspan="2" class="summary-label"></td></tr>';
            echo '<tr><td colspan="4" class="summary-label">Jumlah transaksi</td><td class="summary-value">'.$payments->count().'</td><td colspan="2" class="summary-label"></td></tr>';
            echo '<tr><td colspan="4" class="summary-label">Menunggu / Ditolak</td><td class="summary-value">'.$pendingCount.' / '.$rejectedCount.'</td><td colspan="2" class="summary-label"></td></tr>';
            echo '</table>';
            echo '</body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            Payment::STATUS_APPROVED => 'Lunas',
            Payment::STATUS_PENDING => 'Menunggu',
            Payment::STATUS_REJECTED => 'Ditolak',
            default => $status,
        };
    }
}
