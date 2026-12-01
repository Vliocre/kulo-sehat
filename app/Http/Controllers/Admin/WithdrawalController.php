<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DoctorWithdrawalRequest;
use App\Models\PremiumPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:menunggu,disetujui,ditolak'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $requests = DoctorWithdrawalRequest::query()
            ->with('doctor:id,name,email')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $grossRevenue = (int) PremiumPayment::query()->where('status', PremiumPayment::PAID)->sum('amount');
        $doctorRevenue = (int) intdiv($grossRevenue * (int) config('premium.doctor_share_percent', 30), 100);
        $reservedWithdrawals = (int) DoctorWithdrawalRequest::query()
            ->whereIn('status', [DoctorWithdrawalRequest::STATUS_PENDING, DoctorWithdrawalRequest::STATUS_APPROVED])
            ->sum('amount');
        $pendingWithdrawals = (int) DoctorWithdrawalRequest::query()
            ->where('status', DoctorWithdrawalRequest::STATUS_PENDING)
            ->sum('amount');
        $availableBalance = max(0, $doctorRevenue - $reservedWithdrawals);

        return view('admin.withdrawals.index', compact(
            'requests',
            'filters',
            'grossRevenue',
            'doctorRevenue',
            'reservedWithdrawals',
            'pendingWithdrawals',
            'availableBalance'
        ));
    }

    public function show(DoctorWithdrawalRequest $withdrawal): View
    {
        $withdrawal->load(['doctor:id,name,email,phone,specialty', 'processor:id,name']);

        $grossRevenue = (int) PremiumPayment::query()
            ->where('doctor_id', $withdrawal->doctor_id)
            ->where('status', PremiumPayment::PAID)
            ->sum('amount');
        $doctorSharePercent = (int) config('premium.doctor_share_percent', 30);
        $doctorRevenue = (int) intdiv($grossRevenue * $doctorSharePercent, 100);
        $reservedWithdrawals = (int) DoctorWithdrawalRequest::query()
            ->where('doctor_id', $withdrawal->doctor_id)
            ->whereIn('status', [DoctorWithdrawalRequest::STATUS_PENDING, DoctorWithdrawalRequest::STATUS_APPROVED])
            ->sum('amount');
        $availableBalance = max(0, $doctorRevenue - $reservedWithdrawals);

        return view('admin.withdrawals.show', compact(
            'withdrawal',
            'grossRevenue',
            'doctorRevenue',
            'doctorSharePercent',
            'reservedWithdrawals',
            'availableBalance'
        ));
    }

    public function approve(DoctorWithdrawalRequest $withdrawal): RedirectResponse
    {
        $this->process($withdrawal, DoctorWithdrawalRequest::STATUS_APPROVED, null);

        return redirect()->route('admin.withdrawals.show', $withdrawal)->with('success', 'Pengajuan disetujui. Status ini mencatat persetujuan pengajuan, bukan bukti transfer.');
    }

    public function reject(Request $request, DoctorWithdrawalRequest $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:2000'],
        ], [
            'admin_note.required' => 'Catatan alasan penolakan wajib diisi.',
        ]);

        $this->process($withdrawal, DoctorWithdrawalRequest::STATUS_REJECTED, $validated['admin_note']);

        return redirect()->route('admin.withdrawals.show', $withdrawal)->with('success', 'Pengajuan ditolak.');
    }

    public function pay(Request $request, DoctorWithdrawalRequest $withdrawal): RedirectResponse
    {
        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'proof.required' => 'Bukti transfer wajib diunggah.',
            'proof.mimes' => 'Bukti harus berupa JPG, PNG, WEBP, atau PDF.',
            'proof.max' => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $proofPath = null;
        try {
            $proofPath = $request->file('proof')->store('doctor-withdrawal-proofs/'.$withdrawal->doctor_id, 'local');

            DB::transaction(function () use ($withdrawal, $proofPath) {
                $locked = DoctorWithdrawalRequest::query()->lockForUpdate()->findOrFail($withdrawal->id);
                if ($locked->status !== DoctorWithdrawalRequest::STATUS_APPROVED) {
                    throw ValidationException::withMessages(['status' => 'Pengajuan harus disetujui sebelum ditandai sudah dibayar.']);
                }
                if ($locked->proof_path) {
                    throw ValidationException::withMessages(['proof' => 'Bukti pembayaran untuk pengajuan ini sudah tersimpan.']);
                }

                $locked->update([
                    'proof_path' => $proofPath,
                    'paid_at' => now(),
                    'processed_by' => auth()->id(),
                    'processed_at' => now(),
                ]);
            });
        } catch (\Throwable $exception) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }
            throw $exception;
        }

        return redirect()->route('admin.withdrawals.show', $withdrawal)->with('success', 'Pembayaran manual ditandai sudah dilakukan dan bukti transfer berhasil disimpan.');
    }

    public function proof(DoctorWithdrawalRequest $withdrawal)
    {
        abort_unless($withdrawal->proof_path, 404);

        return Storage::disk('local')->response($withdrawal->proof_path);
    }

    private function process(DoctorWithdrawalRequest $withdrawal, string $status, ?string $note): void
    {
        DB::transaction(function () use ($withdrawal, $status, $note) {
            $locked = DoctorWithdrawalRequest::query()->lockForUpdate()->findOrFail($withdrawal->id);
            if ($locked->status !== DoctorWithdrawalRequest::STATUS_PENDING) {
                throw ValidationException::withMessages(['status' => 'Pengajuan ini sudah diproses.']);
            }

            $locked->update([
                'status' => $status,
                'admin_note' => $note,
                'processed_by' => auth()->id(),
                'processed_at' => now(),
            ]);
        });
    }
}
