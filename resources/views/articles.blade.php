@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <section class="articles section">
        <div class="container">
            <div class="section-header">
                <h1>مقالات وفيديوهات</h1>
                <div class="underline"></div>
            </div>

            <div class="search-filter">
                <form action="{{ route('articles.index') }}" method="GET" class="search-box">
                    <input type="text" name="search" id="search-input" placeholder="ابحث عن فيديو..."
                        value="{{ request('search') }}">
                    <button type="submit" id="search-btn"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="videos-grid" id="videos-container">
                @forelse ($videos as $video)
                    <div class="video-card">
                        <a href="{{ $video->youtube_link }}" target="_blank" rel="noopener">
                            <img class="thumbnail" src="{{ asset('storage/' . $video->thumbnail) }}"
                                alt="{{ $video->title }}">
                        </a>
                        <div class="video-info">
                            <h4 class="video-title">{{ $video->title }}</h4>
                            <p class="video-desc">{{ $video->description }}</p>
                        </div>
                    </div>
                @empty
                    <p>لا توجد فيديوهات حالياً</p>
                @endforelse
            </div>

            <div class="pagination">
                <button id="load-more" class="btn primary-btn">عرض المزيد</button>
            </div>
        </div>
    </section>

@endsection
