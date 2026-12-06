<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => 0,
            'users' => 0,
            'posts_this_week' => 0,
        ];

        try {
            $stats = [
                'posts' => Post::count(),
                'users' => User::count(),
                'posts_this_week' => Post::where('created_at', '>=', now()->startOfWeek())->count(),
            ];
        } catch (\Throwable $e) {
            Log::warning('Gagal memuat statistik landing page: '.$e->getMessage());
        }

        return Inertia::render('Landing', [
            'stats' => $stats,
        ]);
    }
}
