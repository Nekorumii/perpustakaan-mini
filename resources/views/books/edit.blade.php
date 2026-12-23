@extends('layouts.app')

@section('title', 'Edit ' . $book->judul)

@section('content')
    <div class="page-header">
        <div>
            <h1>Edit Buku</h1>
            <p class="muted">Perbarui data buku <strong>{{ $book->judul }}</strong>.</p>
        </div>
        <a href="{{ route('books.show', $book) }}" class="btn btn-secondary">&larr; Kembali ke Detail</a>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data" class="form-layout">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group span-2">
                    <label for="judul">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $book->judul) }}" class="input" required>
                    @error('judul') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis *</label>
                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" class="input" required>
                    @error('penulis') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="penerbit">Penerbit *</label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" class="input" required>
                    @error('penerbit') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" class="input" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" {{ old('kategori', $book->kategori) === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit *</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" min="1000" max="{{ date('Y') + 1 }}" class="input" required>
                    @error('tahun_terbit') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="stok">Stok Eksemplar *</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $book->stok) }}" min="0" class="input" required>
                    @error('stok') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="coverInput">Ganti Cover (opsional, maks. 2 MB)</label>
                    <input type="file" id="coverInput" name="cover" accept="image/png,image/jpeg,image/webp" class="input file-input">
                    @error('cover') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group span-2">
                    <label for="deskripsi">Sinopsis / Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="input">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                    @error('deskripsi') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group span-2">
                    <label>Preview Cover</label>
                    <div id="coverPreview" class="cover-preview-box">
                        @if ($book->cover_url)
                            <img src="{{ $book->cover_url }}" alt="Cover {{ $book->judul }}">
                        @else
                            <span class="muted small">Belum ada cover tersimpan</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('books.show', $book) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui Buku</button>
            </div>
        </form>
    </div>
@endsection