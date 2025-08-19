<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{

    public function index(Request $request)
    {
        $settings = Setting::first();
        $search   = $request->input('search');

        $videos = Video::query()
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->paginate(12);

        return view('articles', compact('settings', 'videos', 'search'));
    }

public function increaseViews(Video $video)
{
    $video->increment('views_count'); // atomic & أسرع
    $video->refresh(); // تأكد إن القيمة المحدثة واصلة للريسبونس

    return response()->json([
        'success'      => true,
        'views_count'  => $video->views_count,
    ]);
}

}
