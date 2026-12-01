<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;
use App\Models\Keluhan;

// Import Controller
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryLandingController;
use App\Http\Controllers\TopicLandingController;
use App\Http\Controllers\TopicsExplorerController;
use App\Http\Controllers\AuthorProfileController;
use App\Models\TopicGuide;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\ArticleController as DoctorArticleController;
use App\Http\Controllers\Doctor\WithdrawalController as DoctorWithdrawalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\TopicGuideController as AdminTopicGuideController;
use App\Http\Controllers\KalkulatorController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\PremiumPaymentController;
use App\Http\Controllers\AiAssistantController;

// RUTE PUBLIK
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kalkulator', [KalkulatorController::class, 'index'])->name('kalkulator.public.index');
Route::post('/kalkulator', [KalkulatorController::class, 'calculate'])->name('kalkulator');
Route::get('/artikel', [ArticleController::class, 'index'])->middleware('auth')->name('articles.public.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->middleware('auth')->name('articles.public.show');
Route::get('/kategori/{slug}', [CategoryLandingController::class, 'show'])->middleware('auth')->name('categories.show');
Route::get('/kategori/{category}/{topic}', [TopicLandingController::class, 'show'])->middleware('auth')->name('topics.show');
Route::get('/panduan-topik', [TopicsExplorerController::class, 'index'])->middleware('auth')->name('topics.all');
Route::get('/penulis/{user}', [AuthorProfileController::class, 'show'])->name('authors.show');

// Mobile WebView helper endpoints (Cloudflare Turnstile & Midtrans finish return)
Route::get('/captcha/turnstile', function () {
    return response()->view('auth.turnstile-mobile', [
        'siteKey' => config('services.turnstile.site_key'),
    ])->header('Cache-Control', 'no-store');
})->name('mobile.turnstile.widget');

Route::get('/payments/midtrans/mobile-return', function () {
    return response(
        '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pembayaran Diproses</title><style>body{font-family:sans-serif;background:#F4F8F7;color:#0F2623;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;text-align:center}.card{background:#fff;padding:28px 24px;border-radius:20px;max-width:340px;box-shadow:0 8px 24px rgba(11,99,87,.08)}h1{font-size:18px;margin:0 0 8px;color:#0B6357}p{font-size:13px;color:#526A65;margin:0;line-height:1.5}</style></head><body><div class="card"><h1>Kembali ke Aplikasi Helavio</h1><p>Pembayaran sedang diverifikasi otomatis. Silakan tutup jendela ini jika aplikasi belum kembali secara otomatis.</p></div></body></html>',
        200,
        ['Content-Type' => 'text/html; charset=UTF-8', 'Cache-Control' => 'no-store']
    );
})->name('payments.midtrans.mobile-return');


// RUTE OTENTIKASI
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->requiresDoctorApproval() && ! $user->canAccessDoctorArea()) {
        Auth::guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors(['role' => 'Akun dokter Anda belum disetujui admin.']);
    }

    if ($user->isApprovedDoctor()) {
        return redirect()->route('doctor.dashboard');
    }

    $latestArticles = Article::where('status', 'published')
                                ->latest()
                                ->take(3)
                                ->get();
    $activePremiumConsultation = $user->hasActivePremium()
        ? Keluhan::with('doctor:id,name,specialty')
            ->where('user_id', $user->id)
            ->where('jenis', 'premium')
            ->whereIn('premium_status', ['requested', 'active'])
            ->latest()
            ->first()
        : null;
    // Ambil kategori topik yang tersedia di database
    $allSlugs = TopicGuide::distinct()->pluck('category_slug')->all();
    $categoriesMap = [
        'bayi' => 'Bayi',
        'remaja' => 'Remaja',
        'dewasa' => 'Dewasa',
        'lansia' => 'Lansia',
    ];
    $topicCategories = [];
    foreach ($allSlugs as $s) {
        $topicCategories[$s] = $categoriesMap[$s] ?? ucfirst($s);
    }

    // Mengirim variabel ke view
    return view('dashboard', compact(
        'latestArticles',
        'topicCategories',
        'activePremiumConsultation'
    ));
    // === AKHIR PERUBAHAN ===

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/artikel-tersimpan', [ProfileController::class, 'savedArticles'])->name('profile.saved-articles');
    Route::get('/profile/gejala-penyakit', [ProfileController::class, 'symptomCategories'])->name('profile.symptoms');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/premium/nonaktifkan', [ProfileController::class, 'deactivatePremium'])->name('profile.premium.deactivate');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/artikel/{article:slug}/simpan', [ArticleController::class, 'bookmark'])->name('articles.bookmark');
    Route::delete('/artikel/{article:slug}/simpan', [ArticleController::class, 'unbookmark'])->name('articles.unbookmark');
    Route::post('/kategori/{category}/{topic}/simpan', [ProfileController::class, 'bookmarkTopic'])->name('topics.bookmark');
    Route::delete('/kategori/{category}/{topic}/simpan', [ProfileController::class, 'unbookmarkTopic'])->name('topics.unbookmark');
});


// RUTE KHUSUS DOKTER
Route::middleware(['auth', 'verified', 'role:dokter'])
    ->prefix('doctor')
    ->as('doctor.')
    ->group(function () {
        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pengajuan-penarikan', [DoctorWithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::post('/pengajuan-penarikan', [DoctorWithdrawalController::class, 'store'])->name('withdrawals.store');
        Route::get('/pengajuan-penarikan/{withdrawal}/bukti', [DoctorWithdrawalController::class, 'proof'])->name('withdrawals.proof');
        Route::resource('articles', DoctorArticleController::class);
});
Route::middleware(['auth', 'verified', 'role:dokter'])->group(function () {
    Route::get('/dokter/dashboard', function () {
        return redirect()->route('doctor.dashboard');
    })->name('dokter.dashboard');
});



// RUTE KHUSUS ADMIN
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('/withdrawals/{withdrawal}', [AdminWithdrawalController::class, 'show'])->name('withdrawals.show');
        Route::patch('/withdrawals/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
        Route::patch('/withdrawals/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');
        Route::post('/withdrawals/{withdrawal}/pay', [AdminWithdrawalController::class, 'pay'])->name('withdrawals.pay');
        Route::get('/withdrawals/{withdrawal}/proof', [AdminWithdrawalController::class, 'proof'])->name('withdrawals.proof');
        Route::post('users/{user}/approve-doctor', [UserManagementController::class, 'approveDoctor'])->name('users.approve-doctor');
        Route::post('users/{user}/reject-doctor', [UserManagementController::class, 'rejectDoctor'])->name('users.reject-doctor');
        Route::get('/premium', [KeluhanController::class, 'indexPremiumAdmin'])->name('premium.index');
        Route::get('/premium/{keluhan}', [KeluhanController::class, 'showPremiumAdmin'])->name('premium.show');
        Route::delete('/premium/{user}', [KeluhanController::class, 'revokePremiumAdmin'])->name('premium.revoke');
        Route::resource('users', UserManagementController::class);
        Route::resource('articles', AdminArticleController::class);
        Route::post('topic-guides/import-defaults', [AdminTopicGuideController::class, 'importDefaults'])->name('topic-guides.import-defaults');
        Route::resource('topic-guides', AdminTopicGuideController::class)->except(['show']);
});


// Memuat route bawaan Breeze
require __DIR__.'/auth.php';

// keluhan

Route::middleware(['auth', 'verified', 'role:pengguna'])->group(function(){

    // USER
    Route::get('/keluhan', 
        [KeluhanController::class,'indexUser'])
        ->name('keluhan.index');

    Route::get('/pilih-dokter',
        [KeluhanController::class, 'indexDoctors'])
        ->name('doctors.index');

    Route::get('/daftar-premium',
        [PremiumPaymentController::class, 'index'])
        ->name('premium.register');

    Route::post('/daftar-premium',
        [PremiumPaymentController::class, 'store'])
        ->middleware('throttle:12,1')->name('premium.activate');

    Route::get('/premium/pembayaran/{payment}', [PremiumPaymentController::class, 'show'])
        ->name('premium.payments.show');
    Route::post('/premium/pembayaran/{payment}/bayar', [PremiumPaymentController::class, 'checkout'])
        ->middleware('throttle:12,1')->name('premium.payments.checkout');
    Route::post('/premium/pembayaran/{payment}/status', [PremiumPaymentController::class, 'refreshStatus'])
        ->middleware('throttle:12,1')->name('premium.payments.refresh');

    Route::get('/percakapan-premium',
        [KeluhanController::class, 'premiumConversations'])
        ->name('premium.conversations.index');

    Route::get('/percakapan-premium/dokter/{doctor}/baru',
        [KeluhanController::class, 'startPremiumConversation'])
        ->name('premium.conversations.start');

    Route::get('/percakapan-premium/{keluhan}',
        [KeluhanController::class, 'premiumConversations'])
        ->whereNumber('keluhan')
        ->name('premium.conversations.show');

    Route::delete('/percakapan-premium/{keluhan}', [KeluhanController::class, 'destroyPremiumConversation'])
        ->whereNumber('keluhan')
        ->name('premium.conversations.destroy');

    Route::post('/keluhan', 
        [KeluhanController::class,'store'])
        ->name('keluhan.store');

    Route::delete('/keluhan/{keluhan}',
        [KeluhanController::class, 'destroy'])
        ->name('keluhan.destroy');

    Route::post('/keluhan-premium/dokter/{doctor}',
        [KeluhanController::class, 'storePremium'])
        ->name('keluhan.premium.store');
});

// DOKTER
Route::middleware(['auth', 'verified', 'role:dokter'])->group(function () {
    Route::get('/dokter/keluhan',
        [KeluhanController::class, 'indexDokter'])
        ->name('dokter.keluhan');
    Route::get('/dokter/layanan-premium', [KeluhanController::class, 'indexPremiumDokter'])->name('dokter.premium');
    Route::get('/dokter/layanan-premium/{keluhan}', [KeluhanController::class, 'indexPremiumDokter'])->name('dokter.premium.show');
    Route::delete('/dokter/layanan-premium/{keluhan}', [KeluhanController::class, 'destroyPremiumConversation'])
        ->whereNumber('keluhan')
        ->name('dokter.premium.destroy');

    Route::post('/dokter/keluhan/{keluhan}',
        [KeluhanController::class, 'jawab'])
        ->name('dokter.keluhan.jawab');

    Route::patch('/dokter/keluhan-premium/{keluhan}/terima',
        [KeluhanController::class, 'acceptPremium'])
        ->name('dokter.keluhan-premium.accept');

    Route::patch('/dokter/keluhan-premium/{keluhan}/tolak',
        [KeluhanController::class, 'rejectPremium'])
        ->name('dokter.keluhan-premium.reject');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/ai-assistant', [AiAssistantController::class, 'index'])->name('ai-assistant.index');
    Route::post('/ai-assistant/messages', [AiAssistantController::class, 'storeMessage'])->name('ai-assistant.messages.store');
    Route::get('/ai-assistant/messages/{message}/images/{image}', [AiAssistantController::class, 'image'])
        ->whereNumber('image')
        ->name('ai-assistant.image');
    Route::post('/keluhan-premium/{keluhan}/pesan',
        [KeluhanController::class, 'sendPremiumMessage'])
        ->name('keluhan.premium.message');

    Route::get('/keluhan-premium/{keluhan}/lampiran/{message}',
        [KeluhanController::class, 'premiumAttachment'])
        ->name('keluhan.premium.attachment');

    Route::patch('/keluhan-premium/{keluhan}/selesai',
        [KeluhanController::class, 'closePremium'])
        ->name('keluhan.premium.close');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/keluhan',
        [KeluhanController::class, 'indexAdmin'])
        ->name('admin.keluhan');

    Route::get('/admin/keluhan/{keluhan}',
        [KeluhanController::class, 'showAdmin'])
        ->name('admin.keluhan.show');

    Route::get('/admin/keluhan/{keluhan}/edit',
        [KeluhanController::class, 'editAdmin'])
        ->name('admin.keluhan.edit');

    Route::put('/admin/keluhan/{keluhan}',
        [KeluhanController::class, 'updateAdmin'])
        ->name('admin.keluhan.update');

    Route::delete('/admin/keluhan/{keluhan}',
        [KeluhanController::class, 'destroyAdmin'])
        ->name('admin.keluhan.destroy');
});
