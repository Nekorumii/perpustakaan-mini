@extends('layouts.app')

@section('title', $book->judul)

@section('content')
    <div class="page-header">
        <a href="{{ route('books.index') }}" class="btn btn-secondary">&larr; Kembali ke Katalog</a>
        <div class="inline-actions">
            <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary">Edit Buku</a>
            <button
                type="button"
                class="btn btn-danger js-open-delete"
                data-action="{{ route('books.destroy', $book) }}"
                data-title="{{ $book->judul }}"
            >
                Hapus
            </button>
        </div>
    </div>

    <div class="detail-grid">
        <section class="card detail-card">
            <div class="detail-cover">
                @if ($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="Cover {{ $book->judul }}" class="book-cover-img">
                @else
                    <div class="book-cover-placeholder large">
                        <span class="cover-cat">{{ $book->kategori }}</span>
                        <span class="cover-initial">{{ mb_strtoupper(mb_substr($book->judul, 0, 1)) }}</span>
                        <span class="cover-title-mini">{{ $book->judul }}</span>
                    </div>
                @endif
            </div>

            <div class="detail-info">
                <div class="badge-row">
                    <span class="chip">{{ $book->kategori }}</span>
                    <span class="badge {{ $book->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                        {{ $book->status }}
                    </span>
                </div>

                <h1>{{ $book->judul }}</h1>
                <p class="author-lead">{{ $book->penulis }}</p>

                <dl class="meta-list">
                    <div>
                        <dt>Penerbit</dt>
                        <dd>{{ $book->penerbit }}</dd>
                    </div>
                    <div>
                        <dt>Tahun Terbit</dt>
                        <dd>{{ $book->tahun_terbit }}</dd>
                    </div>
                    <div>
                        <dt>Stok Tersedia</dt>
                        <dd><strong>{{ $book->stok }}</strong> eksemplar</dd>
                    </div>
                </dl>

                <div class="description-box">
                    <h3>Sinopsis</h3>
                    <p class="muted">{{ $book->deskripsi ?: 'Belum ada sinopsis untuk buku ini.' }}</p>
                </div>
            </div>
        </section>

        <aside class="card borrow-card">
            <h2>Pinjam Buku Ini</h2>
            <p class="muted small">Stok akan berkurang otomatis begitu peminjaman disimpan.</p>

            @if ($book->stok > 0)
                <form method="POST" action="{{ route('loans.store', $book) }}" class="borrow-form">
                    @csrf

                    <div class="form-group">
                        <label for="nama_peminjam">Nama Peminjam *</label>
                        <input type="text" id="nama_peminjam" name="nama_peminjam" value="{{ old('nama_peminjam') }}" class="input" required>
                        @error('nama_peminjam') <small class="error-text">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="nim_kontak">NPM / No. HP</label>
                        <input type="text" id="nim_kontak" name="nim_kontak" value="{{ old('nim_kontak') }}" class="input" placeholder="Opsional">
                        @error('nim_kontak') <small class="error-text">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="tgl_pinjam">Tanggal Pinjam *</label>
                        <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" class="input" required>
                        @error('tgl_pinjam') <small class="error-text">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="tenggat_kembali">Tenggat Kembali *</label>
                        <input type="date" id="tenggat_kembali" name="tenggat_kembali" value="{{ old('tenggat_kembali', date('Y-m-d', strtotime('+7 days'))) }}" class="input" required>
                        @error('tenggat_kembali') <small class="error-text">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Catat Peminjaman</button>
                </form>
            @else
                <div class="empty-inline">
                    <p class="text-danger"><strong>Stok habis.</strong></p>
                    <p class="muted small">Tunggu salah satu buku dikembalikan atau tambah stok lewat menu Edit.</p>
                </div>
            @endif
        </aside>
    </div>

    <section class="card table-card mt-section">
        <div class="card-head">
            <h2>Riwayat Peminjaman Buku Ini</h2>
        </div>

        @if ($book->loans->isEmpty())
            <p class="muted">Belum pernah dipinjam.</p>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>NPM / Kontak</th>
                            <th>Tgl Pinjam</th>
                            <th>Tenggat</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($book->loans as $loan)
                            @php
                                $isLate = $loan->status === 'Dipinjam' && $loan->tenggat_kembali->lt(today());
                            @endphp
                            <tr>
                                <td><strong>{{ $loan->nama_peminjam }}</strong></td>
                                <td>{{ $loan->nim_kontak ?: '-' }}</td>
                                <td>{{ $loan->tgl_pinjam->format('d M Y') }}</td>
                                <td>
                                    {{ $loan->tenggat_kembali->format('d M Y') }}
                                    @if ($isLate)
                                        <span class="badge badge-danger ml-xs">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $loan->status === 'Dikembalikan' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $loan->status }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    @if ($loan->status === 'Dipinjam')
                                        <form method="POST" action="{{ route('loans.return', $loan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary btn-xs">Kembalikan</button>
                                        </form>
                                    @else
                                        <span class="muted small">{{ $loan->tgl_dikembalikan?->format('d M Y') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection