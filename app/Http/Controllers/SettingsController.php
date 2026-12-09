<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Period;
use App\Models\Setting;
use App\Support\Fmt;
use App\Support\Kas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', Kas::settingsPage());
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'group_name' => ['required', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['nullable', 'string', 'max:255'],
            'default_amount' => ['required', 'numeric', 'min:1'],
        ]);

        $settings = Setting::current();
        $settings->group_name = trim($data['group_name']);
        $settings->bank_name = trim((string) ($data['bank_name'] ?? ''));
        $settings->account_number = trim((string) ($data['account_number'] ?? ''));
        $settings->account_holder = trim((string) ($data['account_holder'] ?? ''));
        $settings->default_amount = (int) round($data['default_amount']);
        $settings->save();

        return back()->with('status', 'Pengaturan tersimpan.');
    }

    public function upsertPeriod(Request $request)
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'month' => ['required', 'integer', 'between:1,12'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        Period::query()->updateOrCreate(
            ['year' => $data['year'], 'month' => $data['month']],
            ['amount' => (int) round($data['amount']), 'label' => Fmt::month((int) $data['year'], (int) $data['month'])],
        );

        return back()->with('status', 'Nominal periode tersimpan.');
    }

    public function storeExpense(Request $request)
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'date' => ['nullable', 'date'],
            'proof' => ['required', 'file', 'max:8192', 'mimes:jpg,jpeg,png,webp,gif,heic,pdf'],
        ], [
            'proof.required' => 'Bukti pengeluaran wajib diupload',
            'proof.max' => 'Ukuran file maksimal 8 MB',
            'proof.mimes' => 'Format file harus JPG, PNG, WEBP, GIF, atau PDF',
        ]);

        $file = $request->file('proof');
        $path = $file->store('proofs', 'local');

        Expense::query()->create([
            'description' => trim($data['description']),
            'amount' => (int) round($data['amount']),
            'date' => $data['date'] ?? now()->toDateString(),
            'proof_file' => basename($path),
            'proof_type' => $file->getClientMimeType() ?: 'application/octet-stream',
        ]);

        return back()->with('status', 'Pengeluaran dicatat.');
    }

    public function destroyExpense(Expense $expense)
    {
        if ($expense->proof_file) {
            Storage::disk('local')->delete('proofs/'.basename($expense->proof_file));
        }

        $expense->delete();

        return back()->with('status', 'Pengeluaran dihapus.');
    }
}
