<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Vertical Garden</title>
    <link href="{{ url('landing') }}/assets/img/logo.png" rel="icon" />
    <link rel="stylesheet" href="{{ url('landing') }}/assets/style.css" />
    <link rel="stylesheet" href="{{ url('landing') }}/assets/style/kategori.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- NAVBAR -->
    <x-landing.header/>

    <!-- KATEGORI -->
    <header class="page-head">
      <h1>Kategori Tumbuhan</h1>
      <p>
        Jelajahi koleksi lengkap kami yang disusun berdasarkan jenis tanaman,
        persyaratan perawatan, dan kondisi pertumbuhan.
      </p>
    </header>
    <hr />
    <section class="grid" aria-label="categories">
      <!-- example card repeated -->
      <article class="card" role="article">
        <div class="top">
          <div class="icon">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-house h-6 w-6"
            >
              <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path>
              <path
                d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
              ></path>
            </svg>
          </div>
          <div class="count">4 tanaman</div>
        </div>
        <h3>Tanaman Dalam Ruangan</h3>
        <p>Pendamping yang sempurna untuk rumah dan kantor Anda.</p>
        <div class="tags">
          <span class="tag">Toleransi cahaya rendah</span>
          <span class="tag"> Pemurnian udara</span>
          <span class="tag">Perawatan mudah</span>
        </div>
        <div class="cta">
          <a class="btn primary" href="kategori-in.html">Lihat Detail</a>
        </div>
      </article>

      <article class="card">
        <div class="top">
          <div class="icon">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-tree-pine h-6 w-6"
            >
              <path
                d="m17 14 3 3.3a1 1 0 0 1-.7 1.7H4.7a1 1 0 0 1-.7-1.7L7 14h-.3a1 1 0 0 1-.7-1.7L9 9h-.2A1 1 0 0 1 8 7.3L12 3l4 4.3a1 1 0 0 1-.8 1.7H15l3 3.3a1 1 0 0 1-.7 1.7H17Z"
              ></path>
              <path d="M12 22v-3"></path>
            </svg>
          </div>
          <div class="count">4 tanaman</div>
        </div>
        <h3>Tanaman Luar Ruangan</h3>
        <p>Tanaman taman favorit yang tumbuh subur dalam kondisi alami.</p>
        <div class="tags">
          <span class="tag"> Tahan cuaca</span
          ><span class="tag"> Mekar musiman</span>
        </div>
        <div class="cta">
          <a class="btn primary" href="kategori-in.html"> Lihat Detail</a>
        </div>
      </article>

      <article class="card">
        <div class="top">
          <div class="icon">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-microscope h-4 w-4 text-white"
            >
              <path d="M6 18h8"></path>
              <path d="M3 22h18"></path>
              <path d="M14 22a7 7 0 1 0 0-14h-1"></path>
              <path d="M9 14h2"></path>
              <path d="M9 12a2 2 0 0 1-2-2V6h6v4a2 2 0 0 1-2 2Z"></path>
              <path d="M12 6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3"></path>
            </svg>
          </div>
          <div class="count">4 tanaman</div>
        </div>
        <h3>Ilmu Tumbuhan</h3>
        <p>Ilmu yang mempelajari struktur, pertumbuhan, dan fungsi tanaman.</p>
        <div class="tags">
          <span class="tag"> Fotosintesis</span
          ><span class="tag"> Ilmu Tanaman</span>
        </div>
        <div class="cta">
          <a class="btn primary" href="kategori-in.html"> Lihat Detail</a>
        </div>
      </article>

      <article class="card">
        <div class="top">
          <div class="icon">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="lucide lucide-sprout h-6 w-6"
            >
              <path d="M7 20h10"></path>
              <path d="M10 20c5.5-2.5.8-6.4 3-10"></path>
              <path
                d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"
              ></path>
              <path
                d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"
              ></path>
            </svg>
          </div>
          <div class="count">11 plants</div>
        </div>
        <h3>Jenis Tanaman</h3>
        <p>Tanaman yang dapat digunakan di taman pintar.</p>
        <div class="tags">
          <span class="tag">Kondisi dan pertumbuhan</span
          ><span class="tag">Jenis Tanaman</span>
        </div>
        <div class="cta">
          <a class="btn primary" href="kategori-in.html">Lihat Detail</a>
        </div>
      </article>
    </section>

    <hr class="sep" />
    <hr />
    <section class="popular">
      <h2>Populer Bulan Ini</h2>
      <p>
        Temukan kategori tanaman yang paling banyak dijelajahi oleh sesama
        tukang kebun bulan ini.
      </p>

      <div class="popular-grid">
        <div class="pop-card">
          <div style="display: flex; align-items: center; gap: 12px">
            <div class="icon">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="lucide lucide-house h-4 w-4 text-white"
              >
                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path>
                <path
                  d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                ></path>
              </svg>
            </div>
            <div>
              <h4 style="margin: 0 0 6px">Tanaman Didalam Ruangan</h4>
              <p style="margin: 0; color: var(--muted)">
                Pendamping yang sempurna untuk rumah dan kantor Anda.
              </p>
            </div>
          </div>
          <div style="margin-top: 12px">
            <span
              style="
                background: #ecfdf0;
                color: #065f46;
                padding: 6px 10px;
                border-radius: 999px;
                font-weight: 600;
                font-size: 12px;
              "
              >#1 Popular</span
            >
          </div>
        </div>

        <div class="pop-card">
          <div style="display: flex; align-items: center; gap: 12px">
            <div class="icon">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="lucide lucide-tree-pine h-4 w-4 text-white"
              >
                <path
                  d="m17 14 3 3.3a1 1 0 0 1-.7 1.7H4.7a1 1 0 0 1-.7-1.7L7 14h-.3a1 1 0 0 1-.7-1.7L9 9h-.2A1 1 0 0 1 8 7.3L12 3l4 4.3a1 1 0 0 1-.8 1.7H15l3 3.3a1 1 0 0 1-.7 1.7H17Z"
                ></path>
                <path d="M12 22v-3"></path>
              </svg>
            </div>
            <div>
              <h4 style="margin: 0 0 6px">Tanaman Diluar Ruangan</h4>
              <p style="margin: 0; color: var(--muted)">
                Tanaman taman favorit yang tumbuh subur dalam kondisi alami.
              </p>
            </div>
          </div>
          <div style="margin-top: 12px">
            <span
              style="
                background: #ecfdf0;
                color: #065f46;
                padding: 6px 10px;
                border-radius: 999px;
                font-weight: 600;
                font-size: 12px;
              "
              >#2 Popular</span
            >
          </div>
        </div>

        <div class="pop-card">
          <div style="display: flex; align-items: center; gap: 12px">
            <div class="icon">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="lucide lucide-sprout h-6 w-6"
              >
                <path d="M7 20h10"></path>
                <path d="M10 20c5.5-2.5.8-6.4 3-10"></path>
                <path
                  d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"
                ></path>
                <path
                  d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"
                ></path>
              </svg>
            </div>
            <div>
              <h4 style="margin: 0 0 6px">Jenis Tanaman</h4>
              <p style="margin: 0; color: var(--muted)">
                Tanaman yang dapat digunakan di taman pintar.
              </p>
            </div>
          </div>
          <div style="margin-top: 12px">
            <span
              style="
                background: #ecfdf0;
                color: #065f46;
                padding: 6px 10px;
                border-radius: 999px;
                font-weight: 600;
                font-size: 12px;
              "
              >#3 Popular</span
            >
          </div>
        </div>
      </div>
    </section>

    <script>
      function openCategory(id) {
        document.getElementById("landing").style.display = "none";
        document
          .querySelectorAll(".category-detail")
          .forEach((e) => (e.style.display = "none"));
        document.getElementById(id).style.display = "block";
        window.scrollTo(0, 0);
      }
      function backHome() {
        document
          .querySelectorAll(".category-detail")
          .forEach((e) => (e.style.display = "none"));
        document.getElementById("landing").style.display = "block";
        window.scrollTo(0, 0);
      }
    </script>

    <!-- FOOTER -->
    <x-landing.footer/>
    <!-- FontAwesome Icons -->
    <script
      src="https://kit.fontawesome.com/a076d05399.js"
      crossorigin="anonymous"
    ></script>

    <script src="{{ url('landing') }}/assets/script.js"></script>
    <script
      src="https://kit.fontawesome.com/a076d05399.js"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
