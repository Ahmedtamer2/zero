<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Setting;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $videos = Video::latest()->get();

        return view('index', compact('settings', 'videos'));
    }
}
