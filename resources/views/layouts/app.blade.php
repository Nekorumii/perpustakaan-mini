<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog') — Perpustakaan Mini</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">PM</span>
                <span class="brand-text">Perpustakaan <strong>Mini</strong></span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('home', 'books.index', 'books.show', 'books.edit') ? 'active' : '' }}">
                    Katalog Buku
                </a>
                <a href="{{ route('loans.index') }}" class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                    Peminjaman
                </a>
                <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Buku
                </a>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        @if (session('success'))
            <div class="alert alert-success js-alert" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close js-close-alert" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error js-alert" role="alert">
                <span>{{ session('error') }}</span>
                <button type="button" class="alert-close js-close-alert" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>Perpustakaan Mini &middot; Project Praktikum Pemrograman Web (Laravel & MySQL)</p>
        </div>
    </footer>

    <div id="deleteModal" class="modal-backdrop is-hidden" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
            <h3 id="deleteModalTitle">Hapus Buku?</h3>
            <p class="muted">
                Buku <strong id="deleteBookTitle"></strong> akan dihapus permanen beserta riwayat peminjaman yang sudah selesai.
            </p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary js-close-modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>