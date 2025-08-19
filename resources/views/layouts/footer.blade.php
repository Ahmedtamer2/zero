<footer id="contact">
    <div class="container">
        <div class="footer-content">
            <div class="footer-about">
                <h3>زيرو تسوس أسنان</h3>
                <p>برنامج توعوي شامل للعناية بالأسنان والوقاية من التسوس منذ الطفولة المبكرة وحتى مراحل العمر المتقدمة.
                </p>
            </div>
            <div class="footer-links">
                <h3>روابط مهمة</h3>
                <ul>
                    <li><a href="{{ url('/') }}">الرئيسية</a></li>
                    <li><a href="#about">من نحن</a></li>
                    <li><a href="{{ url('/articles') }}">المقالات</a></li>
                    <li><a href="#contact">تواصل معنا</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>تواصل معنا</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> {{ $settings->email }}</li>
                    <li><i class="fas fa-phone"></i> {{ $settings->phone }}</li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>تابعنا</h3>
                <div class="social-icons">
                    <a href="{{ $settings->facebook }}"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ $settings->instagram }}"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/lavaneers1/"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.youtube.com/@lavaneers-b3y"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.tiktok.com/@lavaneers"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 زيرو تسوس أسنان. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</footer>
