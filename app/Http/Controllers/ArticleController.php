<?php

namespace App\Http\Controllers;

use App\Models\Video;

class ArticleController extends Controller
{
    public function index()
    {

        $videos = Video::latest()->paginate(12);

        return view('articles', compact('videos'));
    }
}
