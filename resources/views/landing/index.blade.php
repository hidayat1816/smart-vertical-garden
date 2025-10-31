<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Vertical Garden</title>
    <link
      href="{{ url('landing') }}/assets/img/logo.png"
      rel="icon"
    />
    <link rel="stylesheet" href="{{ url('landing') }}/assets/style.css" />
    <link rel="stylesheet" href="{{ url('landing') }}/assets/style/home.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  </head>
  <body>
    <!-- NAVBAR -->
    <nav class="navbar">
      <div class="nav-left">
        <img
          src="{{ url('landing') }}/assets/img/logo.png"
          alt="Logo"
          class="logo"
        />
        <h1>Smart Vertical Garden <span class="badge">Blog</span></h1>
      </div>

      {{-- Component Link --}}
      <x-landing.link/>

      <div class="nav-right">
        <div class="search-box">
          <i class="fa fa-search"></i>
          <input type="text" placeholder="Search plant guides..." />
        </div>
      </div>
    </nav>

    <!-- HERO BANNER -->
    <section class="hero" id="home">
      <video class="hero-video" autoplay muted loop playsinline>
        <source src="{{ url('landing') }}/assets/img/hero-bg.mp4" type="video/mp4" />
      </video>
      <div class="hero-overlay">
        <div class="hero-content">
          <h1>Welcome<br /><span>Smart Vertical Garden</span></h1>
          <p>
            Taman vertikal dengan teknologi sensor dan otomatisasi untuk
            memantau serta mengatur kelembapan dan cahaya secara otomatis.
          </p>

        </div>
      </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about-section" id="about">
      <div class="about-content">
        <div class="about-text">
          <h2 data-aos="fade-right" data-aos-delay="50">
            Pengertian Smart Vertical Garden
          </h2>
          <p data-aos="fade-right" data-aos-delay="100">
            Smart Vertical Garden adalah taman vertikal modern yang memanfaatkan
            teknologi sensor dan sistem otomatisasi untuk memantau serta
            mengatur kondisi lingkungan secara cerdas. Teknologi ini
            memungkinkan pengaturan kelembapan tanah, pencahayaan, dan
            penyiraman tanaman secara otomatis sesuai kebutuhan.
          </p>
          <p data-aos="fade-right" data-aos-delay="150">
            Smart Vertical Garden tidak hanya berfungsi sebagai elemen estetika
            bangunan, tetapi juga membantu menciptakan udara yang lebih bersih
            dan lingkungan yang lebih hijau. Dengan sistem pemantauan otomatis,
            perawatan taman menjadi lebih mudah, efisien, dan hemat energi,
            menjadikannya solusi ideal bagi area perkotaan dengan lahan
            terbatas.
          </p>
        </div>

          <div class="img-about" data-aos="fade-left" data-aos-delay="100">
            <img
              src="{{ url('landing') }}/assets/img/home.png"
              alt="SVG"
            />
        </div>
    </section>

    <!-- FOOTER -->
    <x-landing.footer/>

    @stack('scripts')

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>

    <script
      src="https://kit.fontawesome.com/a076d05399.js"
      crossorigin="anonymous"
    ></script>

    <script src="{{ url('landing') }}/assets/script.js"></script>
    <script
      src="https://kit.fontawesome.com/a076d05399.js"
      crossorigin="anonymous"
    ></script>

    <script>
      function goLogin() {
        window.location.href = "login.html";
      }
    </script>
  </body>
</html>
