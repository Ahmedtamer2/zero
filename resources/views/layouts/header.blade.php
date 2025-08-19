<header>
    <nav class="navbar" >
      <div class="container">
        <div class="logo">
          <img src="{{ asset('assets/logo-web.jpeg') }}" alt="تطبيق زيرو تسوس" class="logo-image">
          <a href="{{ url('/') }}" class="logo-name">نحو زيرو تسوس أسنان</a>
        </div>

        <div class="nav-toggle">
          <span></span>
          <span></span>
          <span></span>
        </div>
        <ul class="nav-menu">
          <li><a href="{{ url('/') }}" class="active">الرئيسية</a></li>
          <li><a href="#about">من نحن</a></li>
          <li><a href="#download">التطبيق</a></li>
          <li><a href="{{ url('/articles') }}">المقالات</a></li>
          <li><a href="#contact">تواصل معنا</a></li>
        </ul>
      </div>
    </nav>
</header>
