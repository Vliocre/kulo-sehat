<?php

// Route::get('/test', function () {
//     return response()->json(['message' => 'API OK']);
// });

use App\Http\Controllers\Api\AiAssistantController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\KeluhanController;
use App\Http\Controllers\Api\MidtransNotificationController;
use App\Http\Controllers\Api\PremiumChatController;
use App\Http\Controllers\Api\PremiumPaymentController;
use App\Http\Controllers\Api\TopicGuideController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/captcha-config', [AuthController::class, 'captchaConfig'])
    ->middleware('throttle:60,1');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/auth/google', [AuthController::class, 'google']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/payments/midtrans/notification', MidtransNotificationController::class)
    ->middleware('throttle:120,1')->name('payments.midtrans.notification');

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
    
    // Articles
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/category/{categoryId}', [ArticleController::class, 'byCategory']);
    Route::get('/articles/search', [ArticleController::class, 'search']);
    Route::get('/articles/{id}', [ArticleController::class, 'show']);
    
    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);

    // Topic guides
    Route::get('/topic-categories', [TopicGuideController::class, 'categories']);
    Route::get('/topics', [TopicGuideController::class, 'index']);
    Route::get('/topics/{categorySlug}', [TopicGuideController::class, 'byCategory']);
    Route::get('/topics/{categorySlug}/{topicSlug}', [TopicGuideController::class, 'show']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/user-dashboard', [DashboardController::class, 'userDashboard']);
    
    // History
    Route::get('/history', [HistoryController::class, 'index']);
    Route::get('/history/keluhan/{id}', [HistoryController::class, 'showKeluhan']);
    
    // Keluhan (Complaints)
    Route::get('/keluhan', [KeluhanController::class, 'index']);
    Route::post('/keluhan', [KeluhanController::class, 'store']);
    Route::get('/keluhan/{id}', [KeluhanController::class, 'show']);
    Route::put('/keluhan/{id}', [KeluhanController::class, 'update']);
    Route::delete('/keluhan/{id}', [KeluhanController::class, 'destroy']);

    // Premium Subscription & Midtrans Payments
    Route::get('/premium/plans', [PremiumPaymentController::class, 'plans']);
    Route::post('/premium/payments', [PremiumPaymentController::class, 'store'])
        ->middleware('throttle:12,1');
    Route::get('/premium/payments/{payment}', [PremiumPaymentController::class, 'show']);
    Route::post('/premium/payments/{payment}/checkout', [PremiumPaymentController::class, 'checkout'])
        ->middleware('throttle:12,1');
    Route::post('/premium/payments/{payment}/status', [PremiumPaymentController::class, 'refreshStatus'])
        ->middleware('throttle:12,1');

    // Doctors & Premium Consultation Chat (synced with website)
    Route::get('/doctors', [PremiumChatController::class, 'doctors']);
    Route::get('/premium/conversations', [PremiumChatController::class, 'index']);
    Route::post('/premium/conversations', [PremiumChatController::class, 'store'])
        ->middleware('throttle:20,1');
    Route::get('/premium/conversations/{keluhan}', [PremiumChatController::class, 'show']);
    Route::post('/premium/conversations/{keluhan}/messages', [PremiumChatController::class, 'sendMessage'])
        ->middleware('throttle:60,1');
    Route::patch('/premium/conversations/{keluhan}/close', [PremiumChatController::class, 'close'])
        ->middleware('throttle:20,1');
    Route::get('/premium/conversations/{keluhan}/attachments/{message}', [PremiumChatController::class, 'attachment']);

    // Alice AI Assistant (synced with website ai_assistant_messages)
    Route::get('/ai-assistant', [AiAssistantController::class, 'show']);
    Route::post('/ai-assistant/messages', [AiAssistantController::class, 'storeMessage'])
        ->middleware('throttle:30,1');
    Route::delete('/ai-assistant', [AiAssistantController::class, 'reset'])
        ->middleware('throttle:12,1');
    Route::get('/ai-assistant/messages/{message}/images/{image}', [AiAssistantController::class, 'image']);
});
