@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Detail Topup</h2>
                <a href="{{ route('topup.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Reference Number</p>
                            <h4>{{ $topup->reference }}</h4>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="badge badge-{{ $topup->status === 'completed' ? 'success' : 'warning' }} badge-lg">
                                {{ ucfirst($topup->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Transaksi</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Tanggal Topup</td>
                            <td class="text-end">{{ $topup->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Metode Pembayaran</td>
                            <td class="text-end">
                                @if($topup->metadata['payment_method'] ?? null)
                                    @if($topup->metadata['payment_method'] == 'bank_transfer')
                                        Transfer Bank
                                    @elseif($topup->metadata['payment_method'] == 'ewallet_gopay')
                                        GoPay
                                    @elseif($topup->metadata['payment_method'] == 'ewallet_ovo')
                                        OVO
                                    @elseif($topup->metadata['payment_method'] == 'ewallet_dana')
                                        DANA
                                    @elseif($topup->metadata['payment_method'] == 'virtual_account')
                                        Virtual Account
                                    @elseif($topup->metadata['payment_method'] == 'qr_code')
                                        QR Code
                                    @else
                                        {{ ucfirst(str_replace('_', ' ', $topup->metadata['payment_method'])) }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Catatan</td>
                            <td class="text-end">{{ $topup->metadata['notes'] ?? '-' }}</td>
                        </tr>
                        <tr class="table-light">
                            <td class="fw-bold">Jumlah Topup</td>
                            <td class="text-end fw-bold text-success fs-5">
                                +Rp {{ number_format($topup->amount, 2, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Tambahan</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td class="text-muted">Wallet ID</td>
                            <td class="text-end">#{{ $wallet->id }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">User IP</td>
                            <td class="text-end">{{ $topup->metadata['user_ip'] ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="alert alert-success mt-4">
                <strong>✓ Topup Berhasil!</strong> Saldo wallet Anda telah ditambahkan.
            </div>
        </div>
    </div>
</div>
@endsection
