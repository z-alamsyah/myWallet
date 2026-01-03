@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Tambah Kategori Pengeluaran</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Info:</strong> Kategori yang Anda buat akan tersedia untuk semua user.
                    </div>

                    <form method="POST" action="{{ route('expense-groups.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                id="name" 
                                class="form-control @error('name') is-invalid @enderror" 
                                name="name" 
                                value="{{ old('name') }}" 
                                required 
                                maxlength="100"
                                placeholder="Contoh: Makanan & Minuman"
                                autofocus
                            >
                            <small class="form-text text-muted">Nama kategori harus unik (tidak boleh sama dengan kategori lain)</small>
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi (Opsional)</label>
                            <textarea 
                                id="description" 
                                class="form-control @error('description') is-invalid @enderror" 
                                name="description" 
                                rows="3" 
                                placeholder="Deskripsi singkat tentang kategori ini"
                                maxlength="255"
                            >{{ old('description') }}</textarea>
                            <small class="text-muted">
                                <span id="char-count">0</span>/255 karakter
                            </small>
                            @error('description')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-info btn-lg">
                                <i class="fas fa-save"></i> Simpan Kategori
                            </button>
                            <a href="{{ route('expense-groups.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function() {
        // Character counter for description
        var descriptionInput = document.getElementById('description');
        var charCountDisplay = document.getElementById('char-count');
        
        if (descriptionInput && charCountDisplay) {
            descriptionInput.addEventListener('input', function() {
                var currentLength = this.value.length;
                charCountDisplay.textContent = currentLength;
                
                if (currentLength > 255) {
                    charCountDisplay.classList.add('text-danger');
                } else {
                    charCountDisplay.classList.remove('text-danger');
                }
            });
        }
    })();
</script>
@endpush
@endsection
