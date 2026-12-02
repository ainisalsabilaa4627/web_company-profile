<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">

        <a href="/" class="navbar-brand">
            <img src="{{ asset('images/logomki.png') }}"
                 alt="Logo Master Kuliner"
                 height="45">
        </a>

        <div class="navbar-nav mx-auto">
            <a href="/" class="nav-link">Beranda</a>
            <a href="{{ url('/') }}#mengapamki" class="nav-link">Mengapa MKI</a>
            <a href="{{ url('/paket-usaha') }}" class="nav-link">Paket Usaha</a>
            <a href="{{ url('/caragabung') }}" class="nav-link">Cara Bergabung</a>
        </div>

        <a href="{{ url('/admin/login') }}"
           class="btn btn-orange">
            Administrator
        </a>

    </div>
</nav>