<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Vertical Garden</title>
    <link href="{{ url('landing') }}/assets/img/logo.png" rel="icon" />
    <link rel="stylesheet" href="{{ url('landing') }}/assets/style.css" />
    <link rel="stylesheet" href="{{ url('landing') }}/assets/style/artikel.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  </head>
  <body>
    <!-- NAVBAR -->
    <x-landing.header/>

    <header class="page-head">
      <h1>Artikel Perawatan Tanaman</h1>
      <p>
        Temukan panduan, kiat, dan solusi ahli untuk semua kebutuhan perawatan
        tanaman Anda. Dari dasar hingga teknik lanjutan.
      </p>
    </header>
    <hr />
    <!-- Main Container -->
    <div class="container">
      <aside>
        <h3>Artikel</h3>
        <ul class="categories">
          <li class="active" data-cat="all">Semua Artikel</li>
          <li data-cat="indoor">Tanaman Didalam Ruangan</li>
          <li data-cat="outdoor">Tanaman Diluar Ruangan</li>
          <li data-cat="science">Ilmu Tanaman</li>
          <li data-cat="guide">Panduan Tanaman</li>
          <li data-cat="vertical">Smart Vertical Plants</li>
        </ul>
      </aside>

      <section class="articles">
        <div class="article-grid" id="articleGrid"></div>
      </section>

      <section class="article-detail" id="articleDetail">
        <a href="#" class="back-btn" id="backBtn">← Kembali Ke Artikel</a>
        <img id="detailImg" src="" alt="" />
        <h1 id="detailTitle"></h1>
        <div class="meta" id="detailMeta"></div>
        <p id="detailContent"></p>
      </section>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="footer-bottom">
        <p>© 2025 Smart Vertical Garden. All rights reserved.</p>
      </div>
    </footer>
    <script>
      const articles = [
        {
          id: 1,
          title: "Panduan Merawat Monstera untuk Ruangan Dalam",
          desc: "Pelajari cara menumbuhkan tanaman Monstera yang subur dan sehat di dalam ruangan dengan keseimbangan cahaya, kelembapan, dan nutrisi yang tepat.",
          img: "https://cdn.rri.co.id/berita/Banda_Aceh/o/1744707324528-pexels-huy-phan-316220-3153522/9jkvyllbhup6ule.jpeg",
          category: "indoor",
          author: "Sarah Hijau",
          date: "12 Oktober 2025",
          read: "7 menit baca",
          content: `
        Monstera Deliciosa adalah salah satu tanaman hias dalam ruangan yang sangat populer karena bentuk daunnya yang unik menyerupai jari-jari atau lubang alami yang estetis.
        Tanaman ini sering digunakan untuk mempercantik interior rumah maupun kantor modern.
      `,
        },

        {
          id: 2,
          title:
            "Rahasia Merawat Lidah Mertua agar Tumbuh Subur di Dalam Ruangan",
          desc: "Tanaman yang terkenal tahan banting dan cocok untuk pemula. Pelajari cara menjaga Sansevieria tetap indah dan sehat di ruangan tertutup.",
          img: "https://assets.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/2022/09/21/3613069322.jpg",
          category: "indoor",
          author: "Lina Daun",
          date: "15 Oktober 2025",
          read: "6 menit baca",
          content: `
        Lidah Mertua atau Sansevieria trifasciata dikenal sebagai tanaman hias yang kuat dan mudah dirawat, bahkan di ruangan dengan cahaya minim.
      `,
        },
        {
          id: 3,
          title: "Peace Lily: Si Cantik Penyegar Udara",
          desc: "Peace Lily bukan hanya memperindah ruangan, tapi juga menyaring polutan dan menjaga kualitas udara di rumah Anda.",
          img: "https://thumb.viva.id/vivabanyuwangi/1265x711/2025/05/04/6817853103e19-tanaman-peace-lily-yang-memanjakan-mata_banyuwangi.jpg",
          category: "indoor",
          author: "Raka Putih",
          date: "18 Oktober 2025",
          read: "8 menit baca",
          content: `
        Spathiphyllum atau lebih dikenal sebagai Peace Lily adalah tanaman indoor elegan dengan daun hijau mengilap dan bunga putih yang menenangkan.
      `,
        },
        {
          id: 4,
          title: "Fittonia dan Pilea: Kombinasi Cantik untuk Vertical Garden",
          desc: "Kedua tanaman mini ini sangat cocok untuk memperindah rak vertikal atau taman dinding di dalam ruangan.",
          img: "https://www.intiland.com/wp-content/uploads/2022/12/3-e1670213655304.jpg",
          category: "indoor",
          author: "Dewi Flora",
          date: "22 Oktober 2025",
          read: "6 menit baca",
          content: `
        Fittonia (nerve plant) dan Pilea adalah dua jenis tanaman mungil yang sangat cocok untuk sistem taman vertikal dalam ruangan.
      `,
        },
        {
          id: 5,
          title: "Pemanfaatan AI untuk Pemantauan Pertumbuhan Tanaman Vertikal",
          desc: "Kecerdasan buatan (AI) kini digunakan untuk menganalisis pertumbuhan tanaman, mendeteksi stres, dan mengoptimalkan nutrisi dalam sistem vertical garden.",
          img: "https://hub.kirim.ai/_next/image/?url=https%3A%2F%2Fwp-hub.kirim.ai%2Fwp-content%2Fuploads%2F2025%2F03%2Fexample-374.png&w=3840&q=75",
          category: "science",
          author: "Dr. Anisa Prameswari",
          date: "30 Okt 2025",
          read: "8 menit baca",
          content: `
      Teknologi Artificial Intelligence (AI) memungkinkan sistem pertanian untuk memantau pertumbuhan tanaman secara otomatis.
      Kamera dan sensor mengumpulkan data visual serta lingkungan, lalu AI menganalisis kesehatan tanaman, tingkat klorofil, dan pola pertumbuhan.
  `,
        },

        {
          id: 6,
          title: "Fotosintesis Buatan: Teknologi Masa Depan Pertanian Vertikal",
          desc: "Konsep fotosintesis buatan dapat menjadi solusi efisiensi energi dalam sistem tanam vertikal masa depan.",
          img: "https://earth.org/wp-content/uploads/2022/06/rsz_verticalfarming.jpg",
          category: "science",
          author: "Prof. I Made Wirawan",
          date: "31 Okt 2025",
          read: "10 menit baca",
          content: `
      Fotosintesis buatan adalah teknologi yang meniru proses alami tanaman untuk mengubah cahaya menjadi energi kimia.
      Teknologi ini menggunakan sistem kimia dan material fotokatalis untuk menghasilkan energi dan oksigen dari air dan karbon dioksida
  `,
        },

        {
          id: 7,
          title: "Peran Mikrobioma dalam Kesehatan Tanaman Vertikal",
          desc: "Mikroorganisme seperti bakteri dan jamur berperan penting dalam menjaga keseimbangan nutrisi dan kekebalan tanaman di sistem hidroponik vertikal.",
          img: "https://media.springernature.com/m685/springer-static/image/art%3A10.1038%2Fs41579-024-01079-1/MediaObjects/41579_2024_1079_Fig1_HTML.png",
          category: "science",
          author: "Dr. Lestari Handayani",
          date: "2 Nov 2025",
          read: "7 menit baca",
          content: `
      Mikrobioma tanaman terdiri dari komunitas mikroba seperti bakteri, jamur, dan alga yang hidup di sekitar akar dan daun.
      Mereka membantu tanaman menyerap nutrisi, melawan patogen, dan meningkatkan pertumbuhan.
  `,
        },
        {
          id: 8,
          title: "Adaptasi Tanaman terhadap Lingkungan Vertikal Buatan",
          desc: "Bagaimana tanaman menyesuaikan diri dengan kondisi cahaya, air, dan ruang akar yang terbatas pada sistem vertikal.",
          img: "https://sanjaynursery.com/wp-content/uploads/2025/04/c.webp",
          category: "science",
          author: "Dr. Hendra Wijaya",
          date: "3 Nov 2025",
          read: "6 menit baca",
          content: `
      Dalam sistem vertikal, tanaman beradaptasi dengan pencahayaan buatan dan ruang akar yang terbatas.
      Proses fisiologi seperti respirasi dan transpirasi juga disesuaikan agar tetap optimal meski dalam ruang sempit.
  `,
        },

        {
          id: 9,
          title: "Sirkulasi Udara dan Cahaya dalam Smart Vertical Garden",
          desc: "Optimalisasi pencahayaan LED dan sirkulasi udara menjadi faktor penting dalam pertumbuhan tanaman indoor.",
          img: "https://cdn1-production-images-kly.akamaized.net/bmyVxfAGea61_eXCybW3OtL_5i8=/500x281/smart/filters:quality(75):strip_icc()/kly-media-production/medias/5341620/original/088517000_1757318017-ChatGPT_Image_Sep_8__2025__02_51_32_PM.jpg",
          category: "science",
          author: "Ir. Rudi Santosa",
          date: "4 Nov 2025",
          read: "9 menit baca",
          content: `
      Udara segar menjaga kadar CO₂ yang dibutuhkan untuk fotosintesis.
      Dalam ruangan tertutup, sistem kipas dan ventilasi otomatis digunakan untuk menjaga keseimbangan suhu dan kelembapan.
  `,
        },

        {
          id: 10,
          title: "Memahami Fotosintesis dan Pertumbuhan Tanaman",
          desc: "Jelajahi bagaimana tanaman mengubah sinar matahari menjadi energi yang menopang kehidupan di Bumi.",
          img: "https://www.science-sparks.com/wp-content/uploads/2020/04/Photosynthesis-Diagram-scaled.jpg",
          category: "science",
          author: "Dr. Ivy Bloom",
          date: "10 Okt 2025",
          read: "8 menit baca",
          content:
            "Fotosintesis adalah proses penting di mana tanaman hijau dan organisme lainnya menggunakan sinar matahari untuk menghasilkan nutrisi...",
        },
        {
          id: 11,
          title: "Selada & Pakcoy: Tanaman Ideal untuk Taman Vertikal Pintar",
          desc: "Temukan alasan mengapa selada dan pakcoy tumbuh subur di sistem taman vertikal dan hidroponik.",
          img: "https://www.buildaustralia.com.au/wp-content/uploads/2024/10/shutterstock_1558685009-1.jpg.webp",
          category: "vertical",
          author: "John Roots",
          date: "9 Okt 2025",
          read: "5 menit baca",
          content:
            "Taman vertikal pintar adalah cara efisien untuk menanam sayuran daun seperti selada dan pakcoy di ruang terbatas...",
        },
        {
          id: 12,
          title: "5 Tanaman Dalam Ruangan Terbaik untuk Pemurni Udara",
          desc: "Tanaman-tanaman ini tidak hanya memperindah ruangan, tetapi juga membersihkan udara secara alami.",
          img: "https://thursd.com/storage/media/37783/Air-purifying-houseplants---on-Thursd.jpg",
          category: "indoor",
          author: "Ava Leaf",
          date: "8 Okt 2025",
          read: "6 menit baca",
          content:
            "Penelitian NASA menunjukkan bahwa beberapa tanaman dalam ruangan seperti Peace Lily dan Lidah Mertua membantu menyaring racun dari udara...",
        },
        {
          id: 13,
          title: "Panduan Pemula untuk Perbanyakan Tanaman",
          desc: "Panduan langkah demi langkah untuk memperbanyak tanaman dengan efektif menggunakan air atau tanah.",
          img: "https://www.realsimple.com/thmb/P9g1f-xU0Zr2cq2_3dMwfXizZcM%3D/1500x0/filters%3Ano_upscale%28%29%3Amax_bytes%28150000%29%3Astrip_icc%28%29/impossible-to-kill-outdoor-plants-1-2000-f513b0574cb04674a1bce40b832b28dd.jpg",
          category: "guide",
          author: "Ella Botanica",
          date: "7 Okt 2025",
          read: "9 menit baca",
          content:
            "Perbanyakan tanaman adalah cara mudah dan hemat biaya untuk menggandakan koleksi tanaman Anda...",
        },
        {
          id: 14,
          title: "Panduan Lengkap Membuat Smart Vertical Garden di Rumah",
          desc: "Langkah demi langkah membuat vertical garden cerdas menggunakan sensor kelembapan dan sistem irigasi otomatis.",
          img: "https://i.ytimg.com/vi/STs3IuiIcvc/maxresdefault.jpg",
          category: "guide",
          author: "Laras Flora",
          date: "18 Okt 2025",
          read: "10 menit baca",
          content:
            "Untuk membuat smart vertical garden, pilih dinding yang mendapat cukup cahaya matahari. Gunakan modul pot bertingkat atau sistem rak tanaman vertikal. Pasang sensor kelembapan tanah agar penyiraman dapat diatur otomatis menggunakan mikrokontroler seperti Arduino. Gunakan tanaman dengan kebutuhan air seragam untuk hasil optimal.",
        },
        {
          id: 15,
          title: "Cara Memilih Media Tanam Terbaik untuk Vertical Garden",
          desc: "Media tanam menjadi faktor penting bagi pertumbuhan tanaman vertikal yang sehat dan subur.",
          img: "https://i.ebayimg.com/images/g/BEUAAOSwjUllFtrd/s-l1200.jpg",
          category: "guide",
          author: "Putri Alam",
          date: "12 Okt 2025",
          read: "7 menit baca",
          content:
            "Media tanam ringan seperti campuran cocopeat, sekam bakar, dan kompos sangat cocok untuk sistem vertical garden. Hindari tanah berat yang dapat menyebabkan tekanan berlebih pada dinding penyangga. Pastikan media memiliki drainase yang baik dan mempertahankan kelembapan cukup untuk akar tanaman.",
        },
        {
          id: 16,
          title: "Sistem Irigasi Otomatis pada Vertical Garden",
          desc: "Kenali cara kerja sistem irigasi tetes otomatis yang efisien untuk taman vertikal.",
          img: "https://images.squarespace-cdn.com/content/v1/551b7f01e4b0c16e3f9c8c72/1430203508867-GNG3UGU6Y4OHNI4SRFGI/image-asset.png",
          category: "guide",
          author: "Bima Tumbuh",
          date: "10 Okt 2025",
          read: "6 menit baca",
          content:
            "Sistem irigasi tetes membantu menjaga kelembapan tanah tetap stabil tanpa pemborosan air. Gunakan pipa kecil dengan emitter di setiap pot dan hubungkan dengan timer otomatis. Sensor kelembapan dapat mengontrol kapan air dialirkan ke tiap lapisan vertical garden.",
        },
        {
          id: 17,
          title: "Jenis Tanaman Hias yang Cocok untuk Vertical Garden",
          desc: "Rekomendasi tanaman hias yang tumbuh subur dan estetis di sistem taman vertikal.",
          img: "https://media.architecturaldigest.com/photos/66bfa51bbb9599ad676d0e19/master/w_1600%2Cc_limit/GettyImages-455075581.jpg",
          category: "vertical",
          author: "Novi Daun",
          date: "14 Okt 2025",
          read: "8 menit baca",
          content:
            "Tanaman yang cocok antara lain pakis, sirih gading, philodendron, dan peperomia. Semua jenis ini memiliki akar pendek dan toleran terhadap kondisi cahaya rendah. Kombinasikan beberapa warna daun untuk menciptakan tampilan yang menarik dan alami.",
        },
        {
          id: 18,
          title: "Tanaman Sayur dan Herbal untuk Vertical Garden Rumah",
          desc: "Selain hias, taman vertikal juga bisa digunakan untuk menanam bahan masakan segar.",
          img: "https://image.made-in-china.com/2f0j00SCuqnvjhMIbD/Vertical-Hydroponic-Systems-Leafy-Lettuce-Vegetable-Grow-Rack-Vertical-Indoor-Farming.webp",
          category: "vertical",
          author: "Dwi Hijau",
          date: "9 Okt 2025",
          read: "9 menit baca",
          content:
            "Beberapa tanaman yang cocok antara lain selada, bayam, kangkung, basil, dan mint. Tanaman ini memiliki siklus panen cepat dan tidak memerlukan media terlalu dalam. Pastikan pencahayaan cukup dan lakukan pemangkasan rutin agar pertumbuhan tetap seimbang.",
        },
        {
          id: 19,
          title: "Tanaman Anti Polusi untuk Smart Vertical Garden Perkotaan",
          desc: "Tanaman pilihan yang mampu menyerap polutan udara dan meningkatkan kualitas oksigen di sekitar rumah.",
          img: "https://cdn.shopify.com/s/files/1/0555/8363/7660/files/Urban-plants-vertical-garden-wall.jpg?v=1651034294",
          category: "vertical",
          author: "Dr. Rimba Segar",
          date: "6 Okt 2025",
          read: "6 menit baca",
          content:
            "Beberapa tanaman seperti Sansevieria, Spider Plant, dan Peace Lily terbukti menyerap racun udara seperti formaldehida dan benzena. Sangat cocok untuk vertical garden di area urban. Tanaman ini juga tahan terhadap panas dan kekeringan.",
        },
          {
            id: 20,
            title: "Desain Vertical Garden Tahan Cuaca untuk Area Outdoor",
            desc: "Inspirasi desain taman vertikal yang kuat menghadapi panas dan hujan tanpa merusak struktur tanaman.",
            img: "https://www.bobvila.com/wp-content/uploads/2023/04/iStock-1347919570-vertical-garden-ideas.jpg?quality=85&w=1200",
            category: "outdoor",
            author: "Arsitek Taman Hijau",
            date: "10 Okt 2025",
            read: "7 menit baca",
            content:
              "Vertical garden outdoor memerlukan struktur yang kokoh serta sistem drainase yang baik. Gunakan bahan tahan air seperti rangka stainless steel dan pot serat fiber. Tanaman seperti sirih gading, pothos, dan pakis cocok karena tahan terhadap paparan langsung sinar matahari dan hujan.",
          },
          {
            id: 21,
            title:
              "Sistem Irigasi Otomatis untuk Smart Vertical Garden Outdoor",
            desc: "Teknologi penyiraman otomatis yang menjaga kelembapan optimal tanpa pemborosan air.",
            img: "https://plantaup.com/wp-content/uploads/2024/03/green-wall-automatic-irrigation.jpg",
            category: "outdoor",
            author: "Tekno Flora",
            date: "12 Okt 2025",
            read: "5 menit baca",
            content:
              "Smart irrigation system menggunakan sensor kelembapan tanah dan pengatur waktu digital. Sistem ini secara otomatis menyalakan pompa air hanya ketika tanaman membutuhkan, membantu efisiensi air hingga 40%. Cocok untuk area rooftop atau dinding luar bangunan.",
          },
          {
            id: 22,
            title:
              "Kombinasi Tanaman Hias Outdoor untuk Vertical Garden Estetik",
            desc: "Rekomendasi tanaman hias outdoor yang memberikan nuansa alami dan sejuk pada dinding rumah.",
            img: "https://bloomboxclub.ie/cdn/shop/articles/Vertical_Gardening_Ideas_deb1d5b8-380a-401f-822a-bfdefb56172a_1800x.jpg?v=1759325245",
            category: "outdoor",
            author: "Lestari Flora",
            date: "15 Okt 2025",
            read: "6 menit baca",
            content:
              "Campuran tanaman seperti sirih belanda, pakis boston, dan bromelia menghasilkan tampilan warna-warni alami. Kombinasi warna hijau dan merah marun membuat dinding taman tampak hidup. Pilih tanaman dengan kebutuhan cahaya serupa agar pertumbuhannya seragam.",
          },
          {
            id: 23,
            title:
              "Pemanfaatan Energi Surya untuk Smart Vertical Garden Outdoor",
            desc: "Cara memanfaatkan tenaga surya untuk sistem penyiraman dan pencahayaan vertical garden pintar.",
            img: "https://solarplanet.uk/wp-content/uploads/2023/10/Solar-Panels-for-Gardens.jpg",
            category: "outdoor",
            author: "EcoTech Garden",
            date: "18 Okt 2025",
            read: "8 menit baca",
            content:
              "Panel surya kecil dapat digunakan untuk memberi daya pada pompa air dan sensor lingkungan. Dengan sistem tenaga mandiri ini, vertical garden dapat beroperasi tanpa listrik rumah tangga. Ideal untuk hunian berkonsep ramah lingkungan dan mandiri energi.",
          },
          {
            id: 24,
            title: "Tips Perawatan Rutin Smart Vertical Garden Outdoor",
            desc: "Panduan sederhana menjaga taman vertikal outdoor tetap segar dan indah sepanjang tahun.",
            img: "https://bluestem.ca/wp-content/uploads/2025/03/irrigation-installation-steps.jpg",
            category: "outdoor",
            author: "Taman Tropis",
            date: "22 Okt 2025",
            read: "5 menit baca",
            content:
              "Lakukan pemangkasan ringan setiap dua minggu, bersihkan daun dari debu, dan periksa sistem irigasi agar tidak tersumbat. Gunakan pupuk cair organik sebulan sekali untuk menjaga kesuburan tanaman. Pengecekan sensor kelembapan juga penting agar penyiraman tetap efisien.",
          },
      ];

      const articleGrid = document.getElementById("articleGrid");
      const articleDetail = document.getElementById("articleDetail");
      const backBtn = document.getElementById("backBtn");
      const detailImg = document.getElementById("detailImg");
      const detailTitle = document.getElementById("detailTitle");
      const detailMeta = document.getElementById("detailMeta");
      const detailContent = document.getElementById("detailContent");
      const categories = document.querySelectorAll(".categories li");

      function renderArticles(filter = "all") {
        const filtered =
          filter === "all"
            ? articles
            : articles.filter((a) => a.category === filter);
        articleGrid.innerHTML = filtered
          .map(
            (a) => `
        <div class="card" onclick="openArticle(${a.id})">
          <img src="${a.img}" alt="${a.title}">
          <div class="card-content">
            <h3>${a.title}</h3>
            <p>${a.desc}</p>
            <div class="card-footer">
              <span>${a.author}</span>
              <span>${a.read}</span>
            </div>
          </div>
        </div>
      `
          )
          .join("");
        articleDetail.style.display = "none";
        articleGrid.style.display = "grid";
      }

      function openArticle(id) {
        const a = articles.find((i) => i.id === id);
        detailImg.src = a.img;
        detailTitle.textContent = a.title;
        detailMeta.textContent = `${a.author} • ${a.date} • ${a.read}`;
        detailContent.textContent = a.content;
        articleGrid.style.display = "none";
        articleDetail.style.display = "block";
        window.scrollTo({ top: 0, behavior: "smooth" });
      }

      backBtn.addEventListener("click", (e) => {
        e.preventDefault();
        articleDetail.style.display = "none";
        articleGrid.style.display = "grid";
      });

      categories.forEach((cat) => {
        cat.addEventListener("click", () => {
          categories.forEach((c) => c.classList.remove("active"));
          cat.classList.add("active");
          renderArticles(cat.dataset.cat);
        });
      });

      renderArticles();
    </script>
  </body>
</html>
