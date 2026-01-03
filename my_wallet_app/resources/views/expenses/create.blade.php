@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Catat Pengeluaran</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-warning">
                        <strong>Saldo Saat Ini:</strong> Rp {{ number_format($wallet->balance, 2, ',', '.') }}
                    </div>

                    <form method="POST" action="{{ route('expenses.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Pengeluaran <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input 
                                    type="number" 
                                    id="amount" 
                                    class="form-control @error('amount') is-invalid @enderror" 
                                    name="amount" 
                                    value="{{ old('amount') }}" 
                                    required 
                                    min="1000" 
                                    max="{{ $wallet->balance }}"
                                    step="1000"
                                    placeholder="Masukkan jumlah pengeluaran"
                                    autofocus
                                >
                            </div>
                            <small class="form-text text-muted">
                                Maksimal pengeluaran: Rp {{ number_format($wallet->balance, 2, ',', '.') }}
                            </small>
                            @error('amount')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Jumlah Cepat</label>
                            <div class="row g-2 mb-3">
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-danger w-100 quick-amount" data-amount="10000">
                                        Rp 10.000
                                    </button>
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-danger w-100 quick-amount" data-amount="25000">
                                        Rp 25.000
                                    </button>
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-danger w-100 quick-amount" data-amount="50000">
                                        Rp 50.000
                                    </button>
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-danger w-100 quick-amount" data-amount="100000">
                                        Rp 100.000
                                    </button>
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-danger w-100 quick-amount" data-amount="200000">
                                        Rp 200.000
                                    </button>
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-danger w-100 quick-amount" data-amount="500000">
                                        Rp 500.000
                                    </button>
                                </div>
                            </div>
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
                                    <option value="{{ $group->id }}" {{ old('expense_group_id') == $group->id ? 'selected' : '' }}>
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
                            >{{ old('description') }}</textarea>
                            <small class="text-muted">
                                <span id="char-count">0</span>/500 karakter
                            </small>
                            @error('description')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="fas fa-minus-circle"></i> Catat Pengeluaran
                            </button>
                            <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">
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
        var quickAmountBtns = document.querySelectorAll('.quick-amount');
        
        if (quickAmountBtns.length === 0) {
            console.log('No quick amount buttons found');
            return;
        }
        
        quickAmountBtns.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                var amountInput = document.getElementById('amount');
                if (!amountInput) {
                    console.error('Amount input not found');
                    return;
                }
                
                var amount = this.getAttribute('data-amount');
                if (!amount) {
                    console.error('Amount attribute not found');
                    return;
                }
                
                amountInput.value = amount;
                amountInput.focus();
                
                var event = new Event('input', {
                    bubbles: true,
                    cancelable: true,
                });
                amountInput.dispatchEvent(event);
                
                console.log('Amount set to:', amount);
            });
        });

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
