@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <style>
        .navbar{
            background-color: #4F97F3;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
        }

        .modal-content {
            position: relative;
            background: #fff;
            margin: 5% auto;
            padding: 20px;
            width: 80%;
            max-width: 800px;
            border-radius: 10px;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #000;
            cursor: pointer;
        }

        .custom-pagination nav {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .custom-pagination nav ul {
            display: flex;
            gap: 12px;
            /* مسافة بين الأزرار */
            list-style: none;
            padding: 0;
        }

        .custom-pagination nav li a,
        .custom-pagination nav li span {
            display: inline-block;
            padding: 12px 20px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 10px;
            background: #f8f9fa;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .custom-pagination nav li a:hover {
            background: #007bff;
            color: #fff;
            transform: translateY(-2px);
        }

        .custom-pagination nav li.active span {
            background: #007bff;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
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


            <div class="videos-grid">
                @foreach ($videos as $video)
                    <div class="article" data-id="{{ $video->id }}">
                        <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}" width="200">

                        <h3>{{ $video->title }}</h3>
                        <p>{{ $video->description }}</p>

                        <p class="views">👁️ <span>{{ $video->views_count }}</span> مشاهدة</p>

                        <button class="btn btn-primary watch-video" data-id="{{ $video->id }}"
                            data-link="{{ $video->youtube_link }}" data-url="{{ route('videos.views', $video) }}">
                            ▶ شاهد الفيديو
                        </button>
                    </div>
                @endforeach
            </div>


            <div class="custom-pagination">
                {{ $videos->links() }}
            </div>

    </section>


    <div id="videoModal" class="modal">
        <div class="modal-content">
            <span id="closeModal" class="close">✖</span>
            <div id="videoFrame"></div>
        </div>
    </div>





    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        function getYoutubeEmbedUrl(url) {
            let videoId = "";

            if (url.includes("watch?v=")) {
                videoId = url.split("watch?v=")[1].split("&")[0];
            } else if (url.includes("youtu.be/")) {
                videoId = url.split("youtu.be/")[1].split("?")[0];
            } else if (url.includes("embed/")) {
                videoId = url.split("embed/")[1].split("?")[0];
            } else {
                videoId = url; // fallback لو حد مدخل ID بس
            }

            return "https://www.youtube.com/embed/" + videoId + "?autoplay=1";
        }


        $(document).on('click', '.watch-video', function() {
            var $btn = $(this);
            var url = $btn.data('url'); // راوت الزيادة
            var link = $btn.data('link'); // لينك يوتيوب

            $btn.prop('disabled', true);

            $.post(url).done(function(res) {

                    $btn.closest('.article').find('.views span').text(res.views_count);


                    let embedUrl = getYoutubeEmbedUrl(link);

                    $('#videoFrame').html('<iframe width="100%" height="450" src="' + embedUrl +
                        '" frameborder="0" allowfullscreen></iframe>');
                    $('#videoModal').show();
                })
                .fail(function(xhr) {
                    console.error('Ajax error:', xhr.status, xhr.responseText);
                    alert('حصل خطأ في تحديث المشاهدات (' + xhr.status + ')');
                })
                .always(function() {
                    $btn.prop('disabled', false);
                });
        });


        $('#closeModal').click(function() {
            $('#videoModal').hide().find('#videoFrame').html('');
        });
    </script>

@endsection
