<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class MapController extends Controller
{
    public function showMap()
    {
        // Fetch sessions where the user is authenticated
        $activeSessions = DB::table('sessions')
            ->whereNotNull('user_id') // Only sessions with authenticated users
            ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime'))->timestamp) // Active within session lifetime
            ->get();
    
        // Get the users corresponding to the active sessions
        $loggedInUsers = User::whereIn('id', $activeSessions->pluck('user_id'))->get();
    
        return view('map', compact('loggedInUsers'));
    }
}