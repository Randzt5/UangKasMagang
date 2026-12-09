<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'integer', 'exists:periods,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'note' => ['nullable', 'string', 'max:1000'],
            'proof' => ['required', 'file', 'max:8192', 'mimes:jpg,jpeg,png,webp,gif,heic,pdf'],
        ], [
            'proof.max' => 'Ukuran file maksimal 8 MB',
            'proof.mimes' => 'Format file harus JPG, PNG, WEBP, GIF, atau PDF',
            'proof.required' => 'Bukti transfer wajib diupload',
        ]);

        $period = Period::query()->findOrFail($data['period_id']);
        $file = $request->file('proof');
        $path = $file->store('proofs', 'local');

        Payment::query()->create([
            'user_id' => $request->user()->id,
            'period_id' => $period->id,
            'amount' => (int) round($data['amount']),
            'proof_file' => basename($path),
            'proof_type' => $file->getClientMimeType() ?: 'application/octet-stream',
            'note' => trim((string) ($data['note'] ?? '')),
            'status' => Payment::STATUS_PENDING,
        ]);

        return back()->with('status', 'Bukti transfer terkirim. Menunggu verifikasi admin.');
    }

    public function verify(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['action'] === 'approve') {
            $payment->status = Payment::STATUS_APPROVED;
            $payment->reject_reason = null;
        } else {
            $payment->status = Payment::STATUS_REJECTED;
            $payment->reject_reason = trim((string) ($data['reason'] ?? '')) ?: 'Bukti tidak valid';
        }

        $payment->reviewed_at = now();
        $payment->reviewed_by = $request->user()->id;
        $payment->save();

        return back()->with('status', $data['action'] === 'approve' ? 'Setoran disetujui.' : 'Setoran ditolak.');
    }

    public function destroy(Request $request, Payment $payment)
    {
        $user = $request->user();
        $isOwner = $payment->user_id === $user->id;

        if (! $user->isAdmin() && ! ($isOwner && $payment->status === Payment::STATUS_PENDING)) {
            return back()->withErrors(['payment' => 'Tidak diizinkan menghapus data ini']);
        }

        Storage::disk('local')->delete('proofs/'.basename($payment->proof_file));
        $payment->delete();

        return back()->with('status', 'Data setoran dihapus.');
    }
}
