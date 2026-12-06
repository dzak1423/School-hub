<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Program;
use App\Models\Teacher;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'programs' => Program::where('status', true)->latest('id')->take(3)->get(),
            'activities' => Activity::latest('activity_date')->take(3)->get(),
            'posts' => Post::where('status', true)->latest('published_at')->latest('id')->take(3)->get(),
            'stats' => [
                'programs' => Program::where('status', true)->count(),
                'teachers' => Teacher::count(),
                'facilities' => Facility::count(),
                'activities' => Activity::count(),
            ],
        ]);
    }

    public function about()
    {
        return view('about');
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'counts' => [
                'programs' => Program::count(),
                'teachers' => Teacher::count(),
                'facilities' => Facility::count(),
                'activities' => Activity::count(),
                'posts' => Post::count(),
            ],
            'latestPosts' => Post::latest('id')->take(4)->get(),
            'latestActivities' => Activity::latest('activity_date')->take(4)->get(),
        ]);
    }
}
