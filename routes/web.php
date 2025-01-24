<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    $user = Auth::user();

    $activeUsersCount = DB::table('sessions')
    ->whereNotNull('user_id')
    ->where('user_id', '!=', $user->id) // Exclude the current user
    ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime'))->timestamp)
    ->distinct('user_id')
    ->count();
    // Fetch stats for service providers if applicable
    $stats = null;
    if ($user->role === 'service_provider') {
        $stats = DB::table('services')
        ->join('service_providers', 'services.service_provider_id', '=', 'service_providers.user_id') // Join to access `starting_price`
        ->where('services.service_provider_id', $user->id)
        ->selectRaw("
            COUNT(CASE WHEN services.status = 'completed' THEN 1 END) as jobs_done,
            AVG(services.rating) as average_rating,
            SUM(CASE WHEN services.status = 'completed' THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as acceptance_rate,
            SUM(CASE WHEN services.status = 'failed' THEN 1 ELSE 0 END) as jobs_failed,
            SUM(CASE WHEN services.status = 'completed' THEN service_providers.starting_price END) as total_earned
        ")
        ->first();

        // Default values if there is no data
        $stats->average_rating = number_format($stats->average_rating ?? 0, 1);
        $stats->acceptance_rate = number_format($stats->acceptance_rate ?? 0, 1);
        $stats->jobs_done = $stats->jobs_done ?? 0;
        $stats->jobs_failed = $stats->jobs_failed ?? 0;
        $stats->total_earned = $stats->total_earned ?? 0;
    }

    return view('dashboard', compact('activeUsersCount', 'stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile/complete', [ProfileController::class,  'edit'])->name('profile.edit');
    Route::post('/profile/complete', [ProfileController::class, 'update'])->name('profile.complete');

//    message
    Route::get('/chat', [MessageController::class,'Chat'])->name('chat-page');
    Route::post('/message-create', [MessageController::class,'MessageCreat']);
    Route::get('/get-message-by-receiver-id/{receiver_id}', [MessageController::class,'GetMessageByReceiverId']);


    Route::get('/service-provider-list', [UserController::class,'ServiceProviderList']);
    Route::get('/service-provider-by-id/{id}', [UserController::class,'ServiceProviderByID']);

    Route::post('/update-location', [UserController::class, 'updateLocation']);

});



Route::get('/map', [MapController::class, 'showMap']);





require __DIR__.'/auth.php';
