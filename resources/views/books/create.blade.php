@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="page-header">
        <div>
            <h1>Tambah Buku Baru</h1>
            <p class="muted">Lengkapi informasi buku untuk ditambahkan ke katalog perpustakaan.</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="form-layout">
            @csrf

            <div class="form-grid">
                <div class="form-group span-2">
                    <label for="judul">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" class="input" required>
                    @error('judul') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis *</label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}" class="input" required>
                    @error('penulis') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="penerbit">Penerbit *</label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" class="input" required>
                    @error('penerbit') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" class="input" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" {{ old('kategori') === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit *</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}" min="1000" max="{{ date('Y') + 1 }}" class="input" required>
                    @error('tahun_terbit') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="stok">Stok Eksemplar *</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', 1) }}" min="0" class="input" required>
                    @error('stok') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="coverInput">Cover Buku (opsional, maks. 2 MB)</label>
                    <input type="file" id="coverInput" name="cover" accept="image/png,image/jpeg,image/webp" class="input file-input">
                    @error('cover') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group span-2">
                    <label for="deskripsi">Sinopsis / Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="input" placeholder="Ringkasan singkat isi buku...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group span-2">
                    <label>Preview Cover</label>
                    <div id="coverPreview" class="cover-preview-box">
                        <span class="muted small">Belum ada gambar dipilih</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
            </div>
        </form>
    </div>
@endsection