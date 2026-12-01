<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorWithdrawalRequest;
use App\Models\PremiumPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $request->user();
        $now = Carbon::now(config('app.timezone'));
        $periodStart = $now->copy()->startOfMonth();
        $periodEnd = $now->copy()->endOfMonth();
        $balance = $this->balanceSummary($doctor->id);
        $monthlyRequested = DoctorWithdrawalRequest::query()
            ->where('doctor_id', $doctor->id)
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->whereIn('status', [DoctorWithdrawalRequest::STATUS_PENDING, DoctorWithdrawalRequest::STATUS_APPROVED])
            ->sum('amount');
        $monthlyRemaining = max(0, DoctorWithdrawalRequest::MONTHLY_LIMIT - (int) $monthlyRequested);
        $withdrawable = min($balance['available'], $monthlyRemaining);

        $requests = DoctorWithdrawalRequest::query()
            ->where('doctor_id', $doctor->id)
            ->latest()
            ->paginate(10);
        $latestRequest = $requests->getCollection()->first(fn ($item) => filled($item->payout_account_number));

        return view('doctor.withdrawals.index', [
            'grossRevenue' => $balance['grossRevenue'],
            'doctorRevenue' => $balance['doctorRevenue'],
            'reserved' => $balance['reserved'],
            'availableBalance' => $balance['available'],
            'withdrawable' => $withdrawable,
            'doctorSharePercent' => $balance['sharePercent'],
            'paidPremiumCount' => $balance['paidPremiumCount'],
            'requests' => $requests,
            'latestRequest' => $latestRequest,
            'monthlyLimit' => DoctorWithdrawalRequest::MONTHLY_LIMIT,
            'spent' => (int) $monthlyRequested,
            'remaining' => $monthlyRemaining,
            'periodStart' => $periodStart,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:'.DoctorWithdrawalRequest::MONTHLY_LIMIT],
            'payout_method' => ['required', 'string', 'in:bank_transfer,e_wallet'],
            'payout_provider' => ['required', 'string', 'max:100'],
            'payout_account_number' => ['required', 'string', 'max:100'],
        ], [
            'amount.required' => 'Nominal pengajuan wajib diisi.',
            'amount.integer' => 'Nominal harus berupa bilangan bulat rupiah.',
            'amount.min' => 'Nominal pengajuan harus lebih besar dari nol.',
            'amount.max' => 'Nominal tidak boleh melebihi batas bulanan Rp200.000.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            // Kunci baris dokter agar dua pengajuan bersamaan dihitung berurutan.
            $doctor = $request->user()->newQuery()->lockForUpdate()->findOrFail($request->user()->id);
            $now = Carbon::now(config('app.timezone'));
            $monthlyRequested = DoctorWithdrawalRequest::query()
                ->where('doctor_id', $doctor->id)
                ->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
                ->whereIn('status', [DoctorWithdrawalRequest::STATUS_PENDING, DoctorWithdrawalRequest::STATUS_APPROVED])
                ->sum('amount');
            $monthlyRemaining = max(0, DoctorWithdrawalRequest::MONTHLY_LIMIT - (int) $monthlyRequested);
            $balance = $this->balanceSummary($doctor->id);
            $withdrawable = min($balance['available'], $monthlyRemaining);

            if ((int) $validated['amount'] > $withdrawable) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal melebihi saldo yang dapat diajukan sebesar Rp'.number_format($withdrawable, 0, ',', '.').'.',
                ]);
            }

            $doctor->doctorWithdrawalRequests()->create([
                'amount' => (int) $validated['amount'],
                'payout_method' => $validated['payout_method'],
                'payout_provider' => $validated['payout_provider'],
                'payout_account_number' => $validated['payout_account_number'],
                'status' => DoctorWithdrawalRequest::STATUS_PENDING,
            ]);
        });

        return redirect()->route('doctor.withdrawals.index')->with('success', 'Pengajuan penarikan berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function proof(Request $request, DoctorWithdrawalRequest $withdrawal)
    {
        abort_unless((int) $withdrawal->doctor_id === (int) $request->user()->id && $withdrawal->proof_path, 404);

        return Storage::disk('local')->response($withdrawal->proof_path);
    }

    /** @return array{grossRevenue:int, doctorRevenue:int, reserved:int, available:int, sharePercent:int, paidPremiumCount:int} */
    private function balanceSummary(int $doctorId): array
    {
        $sharePercent = (int) config('premium.doctor_share_percent', 30);
        $paidPayments = PremiumPayment::query()
            ->where('doctor_id', $doctorId)
            ->where('status', PremiumPayment::PAID);
        $grossRevenue = (int) (clone $paidPayments)->sum('amount');
        $paidPremiumCount = (int) (clone $paidPayments)->count();
        $doctorRevenue = intdiv($grossRevenue * $sharePercent, 100);
        $reserved = (int) DoctorWithdrawalRequest::query()
            ->where('doctor_id', $doctorId)
            ->whereIn('status', [DoctorWithdrawalRequest::STATUS_PENDING, DoctorWithdrawalRequest::STATUS_APPROVED])
            ->sum('amount');

        return [
            'grossRevenue' => $grossRevenue,
            'doctorRevenue' => $doctorRevenue,
            'reserved' => $reserved,
            'available' => max(0, $doctorRevenue - $reserved),
            'sharePercent' => $sharePercent,
            'paidPremiumCount' => $paidPremiumCount,
        ];
    }
}
