@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <section class="page-header">
        <div>
            <h1>Daftar Peminjaman</h1>
            <p class="muted">Pantau buku yang sedang dipinjam dan proses pengembalian dengan satu klik.</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Ke Katalog Buku</a>
    </section>

    <section class="stats-grid stats-3">
        <div class="stat-card">
            <span class="stat-label">Sedang Dipinjam</span>
            <strong class="stat-value text-warning">{{ $summary['aktif'] }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Melewati Tenggat</span>
            <strong class="stat-value text-danger">{{ $summary['terlambat'] }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Sudah Dikembalikan</span>
            <strong class="stat-value text-success">{{ $summary['selesai'] }}</strong>
        </div>
    </section>

    <div class="tab-bar">
        <a href="{{ route('loans.index') }}" class="tab-pill {{ !request('status') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('loans.index', ['status' => 'Dipinjam']) }}" class="tab-pill {{ request('status') === 'Dipinjam' ? 'active' : '' }}">Dipinjam</a>
        <a href="{{ route('loans.index', ['status' => 'Dikembalikan']) }}" class="tab-pill {{ request('status') === 'Dikembalikan' ? 'active' : '' }}">Dikembalikan</a>
    </div>

    <section class="card table-card">
        @if ($loans->isEmpty())
            <div class="empty-state">
                <h3>Belum ada catatan peminjaman</h3>
                <p class="muted">Buka halaman detail salah satu buku untuk mencatat peminjaman baru.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Tenggat Kembali</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            @php
                                $isLate = $loan->status === 'Dipinjam' && $loan->tenggat_kembali->lt(today());
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('books.show', $loan->book) }}" class="table-title">{{ $loan->book->judul }}</a>
                                    <div class="muted small">{{ $loan->book->penulis }}</div>
                                </td>
                                <td>
                                    <strong>{{ $loan->nama_peminjam }}</strong>
                                    @if ($loan->nim_kontak)
                                        <div class="muted small">{{ $loan->nim_kontak }}</div>
                                    @endif
                                </td>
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
                                        <span class="muted small">Kembali {{ $loan->tgl_dikembalikan?->format('d M Y') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($loans->hasPages())
                <div class="pagination-wrap pagination-inner">
                    <span class="muted small">Hal {{ $loans->currentPage() }} dari {{ $loans->lastPage() }}</span>
                    <div class="pagination-controls">
                        @if (!$loans->onFirstPage())
                            <a href="{{ $loans->previousPageUrl() }}" class="btn btn-secondary btn-sm">Sebelumnya</a>
                        @endif
                        @if ($loans->hasMorePages())
                            <a href="{{ $loans->nextPageUrl() }}" class="btn btn-secondary btn-sm">Berikutnya</a>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </section>
@endsection