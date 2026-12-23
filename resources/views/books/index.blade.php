@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
    <section class="page-header">
        <div>
            <h1>Katalog Buku</h1>
            <p class="muted">Kelola koleksi, pantau ketersediaan stok, dan catat peminjaman dengan rapi.</p>
        </div>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Total Judul</span>
            <strong class="stat-value">{{ $stats['total_judul'] }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Eksemplar Tersedia</span>
            <strong class="stat-value text-success">{{ $stats['total_stok'] }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Sedang Dipinjam</span>
            <strong class="stat-value text-warning">{{ $stats['sedang_dipinjam'] }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Total Transaksi</span>
            <strong class="stat-value text-accent">{{ $stats['total_pinjam'] }}</strong>
        </div>
    </section>

    <section class="toolbar card">
        <form method="GET" action="{{ route('books.index') }}" class="filter-form">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul, penulis, atau penerbit..."
                class="input search-input"
            >

            <select name="kategori" class="input select-input" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" {{ request('kategori') === $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="input select-input" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
            </select>

            <button type="submit" class="btn btn-primary">Cari</button>

            @if (request()->hasAny(['search', 'kategori', 'status']) && (request('search') || request('kategori') || request('status')))
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="view-toggle" role="group" aria-label="Pilih mode tampilan">
            <button type="button" class="toggle-btn js-view-btn" data-view="grid">Grid</button>
            <button type="button" class="toggle-btn js-view-btn" data-view="table">Tabel</button>
        </div>
    </section>

    @if ($books->isEmpty())
        <div class="empty-state card">
            <h3>Tidak ada buku ditemukan</h3>
            <p class="muted">Coba ubah kata kunci pencarian atau tambahkan buku baru ke katalog.</p>
            <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku Pertama</a>
        </div>
    @else
        <div id="booksGridView" class="books-grid">
            @foreach ($books as $book)
                <article class="book-card">
                    <a href="{{ route('books.show', $book) }}" class="book-cover-wrap">
                        @if ($book->cover_url)
                            <img src="{{ $book->cover_url }}" alt="Cover {{ $book->judul }}" class="book-cover-img">
                        @else
                            <div class="book-cover-placeholder">
                                <span class="cover-cat">{{ $book->kategori }}</span>
                                <span class="cover-initial">{{ mb_strtoupper(mb_substr($book->judul, 0, 1)) }}</span>
                                <span class="cover-title-mini">{{ $book->judul }}</span>
                            </div>
                        @endif
                        <span class="badge badge-floating {{ $book->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                            {{ $book->status }}
                        </span>
                    </a>

                    <div class="book-body">
                        <div class="book-meta-top">
                            <span class="chip">{{ $book->kategori }}</span>
                            <span class="muted small">{{ $book->tahun_terbit }}</span>
                        </div>

                        <h2 class="book-title">
                            <a href="{{ route('books.show', $book) }}">{{ $book->judul }}</a>
                        </h2>
                        <p class="book-author muted">{{ $book->penulis }}</p>

                        <div class="book-footer">
                            <span class="small">Stok: <strong>{{ $book->stok }}</strong></span>
                            <div class="inline-actions">
                                <a href="{{ route('books.edit', $book) }}" class="link-btn">Edit</a>
                                <button
                                    type="button"
                                    class="link-btn link-danger js-open-delete"
                                    data-action="{{ route('books.destroy', $book) }}"
                                    data-title="{{ $book->judul }}"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="booksTableView" class="table-card card is-hidden">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>
                                    <a href="{{ route('books.show', $book) }}" class="table-title">{{ $book->judul }}</a>
                                    <div class="muted small">{{ $book->penerbit }}</div>
                                </td>
                                <td>{{ $book->penulis }}</td>
                                <td><span class="chip">{{ $book->kategori }}</span></td>
                                <td>{{ $book->tahun_terbit }}</td>
                                <td><strong>{{ $book->stok }}</strong></td>
                                <td>
                                    <span class="badge {{ $book->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                                        {{ $book->status }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="inline-actions justify-end">
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-secondary btn-xs">Detail</a>
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary btn-xs">Edit</a>
                                        <button
                                            type="button"
                                            class="btn btn-danger btn-xs js-open-delete"
                                            data-action="{{ route('books.destroy', $book) }}"
                                            data-title="{{ $book->judul }}"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($books->hasPages())
            <div class="pagination-wrap">
                <span class="muted small">
                    Menampilkan {{ $books->firstItem() }}–{{ $books->lastItem() }} dari {{ $books->total() }} buku
                </span>
                <div class="pagination-controls">
                    @if ($books->onFirstPage())
                        <span class="btn btn-secondary btn-sm disabled">Sebelumnya</span>
                    @else
                        <a href="{{ $books->previousPageUrl() }}" class="btn btn-secondary btn-sm">Sebelumnya</a>
                    @endif

                    <span class="page-indicator">Hal {{ $books->currentPage() }} / {{ $books->lastPage() }}</span>

                    @if ($books->hasMorePages())
                        <a href="{{ $books->nextPageUrl() }}" class="btn btn-secondary btn-sm">Berikutnya</a>
                    @else
                        <span class="btn btn-secondary btn-sm disabled">Berikutnya</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
@endsection