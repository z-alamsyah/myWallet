@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Riwayat Topup</h2>
                <a href="{{ route('topup.create') }}" class="btn btn-primary">
                    + Topup Saldo
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Saldo Saat Ini</h6>
                    <h3 class="text-primary">Rp {{ number_format($wallet->balance, 2, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Riwayat Transaksi</h5>
                </div>
                <div class="card-body">
                    @if($topups->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Reference</th>
                                        <th>Tanggal</th>
                                        <th>Jumlah</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topups as $topup)
                                        <tr>
                                            <td>{{ $topup->reference }}</td>
                                            <td>{{ $topup->created_at->format('d M Y H:i') }}</td>
                                            <td class="text-success">+Rp {{ number_format($topup->amount, 2, ',', '.') }}</td>
                                            <td>{{ $topup->metadata['payment_method'] ?? '-' }}</td>
                                            <td>
                                                <span class="badge badge-{{ $topup->status === 'completed' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($topup->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('topup.show', $topup->id) }}" class="btn btn-sm btn-info">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $topups->links() }}
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted">Belum ada riwayat topup</p>
                            <a href="{{ route('topup.create') }}" class="btn btn-primary">
                                Lakukan Topup Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
