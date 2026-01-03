@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Topup Saldo Wallet</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Saldo Saat Ini:</strong> Rp {{ number_format($wallet->balance, 2, ',', '.') }}
                    </div>

                    <form method="POST" action="{{ route('topup.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Topup <span class="text-danger">*</span></label>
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
                                    max="10000000" 
                                    step="1000"
                                    placeholder="Masukkan jumlah topup"
                                    autofocus
                                >
                            </div>
                            <small class="form-text text-muted">Minimal Rp 1.000, Maksimal Rp 10.000.000</small>
                            @error('amount')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Jumlah Cepat</label>
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary w-100 quick-amount" data-amount="50000">
                                        Rp 50.000
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary w-100 quick-amount" data-amount="100000">
                                        Rp 100.000
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary w-100 quick-amount" data-amount="200000">
                                        Rp 200.000
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary w-100 quick-amount" data-amount="500000">
                                        Rp 500.000
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary w-100 quick-amount" data-amount="1000000">
                                        Rp 1.000.000
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-secondary w-100 quick-amount" data-amount="2000000">
                                        Rp 2.000.000
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select 
                                id="payment_method" 
                                class="form-select @error('payment_method') is-invalid @enderror" 
                                name="payment_method" 
                                required
                            >
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="ewallet_gopay" {{ old('payment_method') == 'ewallet_gopay' ? 'selected' : '' }}>GoPay</option>
                                <option value="ewallet_ovo" {{ old('payment_method') == 'ewallet_ovo' ? 'selected' : '' }}>OVO</option>
                                <option value="ewallet_dana" {{ old('payment_method') == 'ewallet_dana' ? 'selected' : '' }}>DANA</option>
                                <option value="virtual_account" {{ old('payment_method') == 'virtual_account' ? 'selected' : '' }}>Virtual Account</option>
                                <option value="qr_code" {{ old('payment_method') == 'qr_code' ? 'selected' : '' }}>QR Code</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea 
                                id="notes" 
                                class="form-control @error('notes') is-invalid @enderror" 
                                name="notes" 
                                rows="3" 
                                placeholder="Tambahkan catatan untuk topup ini"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus-circle"></i> Topup Sekarang
                            </button>
                            <a href="{{ route('topup.index') }}" class="btn btn-outline-secondary">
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
    })();
</script>
@endpush
@endsection
