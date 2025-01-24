<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class MapController extends Controller
{
    public function showMap()
    {
        $user = auth()->user();

        // Fetch active sessions excluding the current user
        $activeSessions = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('user_id', '!=', $user->id)
            ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime'))->timestamp)
            ->get();

        // Fetch users based on role and active session
        $loggedInUsers = User::whereIn('id', $activeSessions->pluck('user_id'))
            ->when($user->role === 'consumer', function ($query) {
                $query->where('role', 'service_provider');
            })
            ->when($user->role === 'service_provider', function ($query) {
                $query->where('role', 'consumer');
            })
            ->with('serviceProvider') // Eager load service provider details
            ->get();

        return view('map', ['loggedInUsers' => $loggedInUsers, 'user' => $user]);
    }

}