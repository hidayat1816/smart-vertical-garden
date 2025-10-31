<nav class="navbar">
    <div class="nav-left">
        <img src="{{ url('landing') }}/assets/img/logo.png" alt="Logo" class="logo" />
        <h1>Smart Vertical Garden <span class="badge">Blog</span></h1>
    </div>

    {{-- Component Link --}}
    <x-landing.link />

    <div class="nav-right">
        <div class="search-box">
            <i class="fa fa-search"></i>
            <input type="text" placeholder="Search plant guides..." />
        </div>
    </div>
</nav>
