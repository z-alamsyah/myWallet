@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Edit Pengeluaran</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Saldo Saat Ini:</strong> Rp {{ number_format($wallet->balance, 2, ',', '.') }}<br>
                        <strong>Jumlah Lama:</strong> Rp {{ number_format($expense->amount, 2, ',', '.') }}
                    </div>

                    <form method="POST" action="{{ route('expenses.update', $expense->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Pengeluaran <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input 
                                    type="number" 
                                    id="amount" 
                                    class="form-control @error('amount') is-invalid @enderror" 
                                    name="amount" 
                                    value="{{ old('amount', $expense->amount) }}" 
                                    required 
                                    min="1000" 
                                    step="1000"
                                    placeholder="Masukkan jumlah pengeluaran"
                                    autofocus
                                >
                            </div>
                            <small class="form-text text-warning">
                                Jika mengubah jumlah, saldo akan disesuaikan secara otomatis
                            </small>
                            @error('amount')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="expense_group_id" class="form-label">Kategori Pengeluaran <span class="text-danger">*</span></label>
                            <select 
                                id="expense_group_id" 
                                class="form-select @error('expense_group_id') is-invalid @enderror" 
                                name="expense_group_id" 
                                required
                            >
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($expenseGroups as $group)
                                    <option value="{{ $group->id }}" {{ old('expense_group_id', $expense->expense_group_id) == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                        @if($group->description)
                                            <small class="text-muted"> - {{ $group->description }}</small>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('expense_group_id')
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
                                placeholder="Tambahkan catatan untuk pengeluaran ini"
                                maxlength="500"
                            >{{ old('description', $expense->description) }}</textarea>
                            <small class="text-muted">
                                <span id="char-count">{{ old('description', $expense->description ?? '') ? strlen(old('description', $expense->description ?? '')) : 0 }}</span>/500 karakter
                            </small>
                            @error('description')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Update Pengeluaran
                            </button>
                            <a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-outline-secondary">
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
                
                if (currentLength > 500) {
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
