<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get user statistics
        $postsCount = Post::where('user_id', $user->id)->count();
        $publishedCount = Post::where('user_id', $user->id)->where('status', 'published')->count();
        $draftCount = Post::where('user_id', $user->id)->where('status', 'draft')->count();
        $commentsCount = $user->comments()->count();
        $likesReceived = Like::whereIn('post_id', Post::where('user_id', $user->id)->pluck('id'))->count();
        $recentPosts = Post::where('user_id', $user->id)->latest()->take(5)->get();

        return view('dashboard', [
            'postsCount' => $postsCount,
            'publishedCount' => $publishedCount,
            'draftCount' => $draftCount,
            'commentsCount' => $commentsCount,
            'likesReceived' => $likesReceived,
            'recentPosts' => $recentPosts,
        ]);
    }

    
}