<!-- Sidebar Start -->
<aside class="left-sidebar" style="background: linear-gradient(180deg, #1976d2, #2196f3); min-height: 100vh; color: #fff;">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between px-3 py-3 border-bottom border-light">
      <a href="/admin" class="text-nowrap logo-img d-flex align-items-center">
        <img src="{{ url('src') }}/assets/images/logos/favicon.png" width="35" alt="Logo" />
        <span class="ms-2 fw-bold text-white" style="font-size: 17px;">Smart Vertical Garden</span>
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-8"></i>
      </div>
    </div>

    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar>
      <ul id="sidebarnav" class="px-2 mt-3">
        <!-- Dashboard -->
        <li class="nav-small-cap text-uppercase fw-bold mb-2" style="font-size: 14px; color: #ffffff;">
          <i class="ti ti-dots nav-small-cap-icon fs-5 text-white-50"></i>
          <span class="hide-menu text-white fw-bold">Menu Utama</span>
        </li>

        <li class="sidebar-item mb-1">
          <a class="sidebar-link text-white d-flex align-items-center gap-2 p-2 rounded hover-link" href="/admin">
            <i class="ti ti-layout-dashboard"></i>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>

        <li class="sidebar-item mb-1">
          <a class="sidebar-link text-white d-flex align-items-center gap-2 p-2 rounded hover-link" href="/admin/artikel">
            <i class="ti ti-news"></i>
            <span class="hide-menu">Artikel</span>
          </a>
        </li>

        <li class="sidebar-item mb-1">
          <a class="sidebar-link text-white d-flex align-items-center gap-2 p-2 rounded hover-link" href="/admin/kategori">
            <i class="ti ti-tags"></i>
            <span class="hide-menu">Kategori</span>
          </a>
        </li>

        <li class="sidebar-item mb-1">
          <a class="sidebar-link text-white d-flex align-items-center gap-2 p-2 rounded hover-link" href="/admin/halaman">
            <i class="ti ti-file-text"></i>
            <span class="hide-menu">Halaman</span>
          </a>
        </li>

        <li class="sidebar-item mb-1">
          <a class="sidebar-link text-white d-flex align-items-center gap-2 p-2 rounded hover-link" href="/admin/kontak">
            <i class="ti ti-mail"></i>
            <span class="hide-menu">Kontak</span>
          </a>
        </li>
      </ul>
    </nav>
    <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>
<!-- Sidebar End -->
