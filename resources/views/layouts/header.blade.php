<header class="site-header">
    <nav class="main-nav">
        <ul>
            <li>
                <a href="{{ url('/beranda') }}" class="{{ Request::is('beranda') ? 'active' : '' }}">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ url('/data_diri') }}" class="{{ Request::is('data_diri') ? 'active' : '' }}">
                    Data Diri
                </a>
            </li>
            <li>
                <a href="{{ url('/aktivitas') }}" class="{{ Request::is('aktivitas') ? 'active' : '' }}">
                    Aktivitas
                </a>
            </li>
            <li>
                <a href="{{ url('/kontak') }}" class="{{ Request::is('kontak') ? 'active' : '' }}">
                    Kontak
                </a>
            </li>
        </ul>
    </nav>
</header>
