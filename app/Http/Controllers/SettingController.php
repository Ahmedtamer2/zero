<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {

        $settings = Setting::first();

        return view('settings.index', compact('settings'));
    }
}
