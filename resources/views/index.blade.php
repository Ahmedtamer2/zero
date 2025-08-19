@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

    <section class="hero">
        <div class="slider">
            <div class="slide active">
                <div class="slide-content">
                    <h1> نحو زيرو تسوس أسنان</h1>
                    <p>معاً نحو ابتسامة صحية خالية من التسوس</p>
                    <a href="#about" class="btn primary-btn">تعرف علينا</a>
                </div>
                <div class="slide-image">
                    <img src="{{ asset('assets/slider2.jpeg') }}" alt="أسنان صحية">
                </div>
            </div>
            <div class="slide">
                <div class="slide-content">
                    <h1>صحة أسنانك تبدأ من هنا</h1>
                    <p>برنامج توعوي شامل للعناية بالأسنان</p>
                    <a href="#download" class="btn primary-btn">حمل التطبيق</a>
                </div>
                <div class="slide-image">
                    <img src="{{ asset('assets/sliders.png') }}" alt="عناية بالأسنان">
                </div>
            </div>
            <div class="slide-controls">
                <button class="prev-btn"><i class="fas fa-chevron-right"></i></button>
                <div class="slide-dots">
                    <span class="dot active"></span>
                    <span class="dot"></span>
                </div>
                <button class="next-btn"><i class="fas fa-chevron-left"></i></button>
            </div>
        </div>
    </section>

    <section id="about" class="about section">
        <div class="container">
            <h2>من نحن</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>{{ $settings->about_us }}</p>
                </div>

                <div class="about-image">
                    <img src="{{ asset('storage/' . $settings->about_us_image) }}" alt="عنّا">
                </div>
            </div>

            <div class="volunteer-box">
                <div class="volunteer-content">
                    <h3>هل تريد التطوع مع فريق العمل؟</h3>
                    <p>نرحب بانضمامك لفريقنا لنشر الوعي الصحي وتحقيق هدفنا المشترك</p>
                </div>
                <a href="{{ $settings->join_team_link }}" target="_blank">انضم للفريق</a>
            </div>
        </div>
    </section>

    <section id="download" class="download section">
        <div class="container">
            <div class="section-header">
                <h2>حمل التطبيق</h2>
                <div class="underline"></div>
            </div>

            <div class="logo-app">
                <img src="{{ asset('assets/logo.jpeg') }}" alt="تطبيق زيرو تسوس" class="logo-image">
            </div>

            <div class="download-content">
                <div class="download-text">
                    <h3>تطبيق Dental Dinar</h3>
                    <p>احصل على نصائح وإرشادات يومية للعناية بأسنانك ومتابعة صحتها</p>
                    <p>متوفر الآن على متجر جوجل بلاي وآب ستور</p>

                    <div class="download-buttons">
                        <a href="{{ $settings->app_android_link }}" class="store-btn" target="_blank" rel="noopener noreferrer">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                                alt="Google Play">
                        </a>
                        <a href="{{ $settings->app_ios_link }}" target="_blank" rel="noopener noreferrer">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg"
                                alt="App Store">
                        </a>
                    </div>
                </div>

                <div class="app-preview">
                    <img src=" {{ asset('storage/' . $settings->app_android_image) }}" alt="تطبيق زيرو تسوس">
                    <img src="{{ asset('storage/' . $settings->app_ios_image) }}" alt="تطبيق زيرو تسوس">
                </div>
            </div>
        </div>
    </section>


@endsection
