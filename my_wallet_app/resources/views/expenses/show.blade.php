@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Detail Pengeluaran</h2>
                <div>
                    @if(!$expense->trashed())
                        <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form 
                            method="POST" 
                            action="{{ route('expenses.destroy', $expense->id) }}" 
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini? Saldo akan dikembalikan.')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    @else
                        <span class="badge bg-secondary fs-6">Pengeluaran Dihapus</span>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Reference Number</p>
                            <h4><code>{{ $expense->reference }}</code></h4>
                        </div>
                        <div class="col-md-6 text-md-end">
                            @if($expense->trashed())
                                <span class="badge bg-secondary">Dihapus</span>
                            @else
                                <span class="badge bg-success">Aktif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pengeluaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Tanggal Pengeluaran</td>
                            <td class="text-end">{{ $expense->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kategori</td>
                            <td class="text-end">
                                <span class="badge bg-info">{{ $expense->expenseGroup->name }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Deskripsi Kategori</td>
                            <td class="text-end">
                                {{ $expense->expenseGroup->description ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Deskripsi Pengeluaran</td>
                            <td class="text-end">
                                @if($expense->description)
                                    {{ $expense->description }}
                                @else
                                    <em class="text-muted">Tidak ada deskripsi</em>
                                @endif
                            </td>
                        </tr>
                        @if($expense->deleted_at)
                        <tr class="table-light">
                            <td class="text-muted">Dihapus pada</td>
                            <td class="text-end">
                                {{ $expense->deleted_at->format('d F Y H:i:s') }}
                            </td>
                        </tr>
                        @endif
                        <tr class="table-danger">
                            <td class="fw-bold">Jumlah Pengeluaran</td>
                            <td class="text-end fw-bold fs-5">
                                -Rp {{ number_format($expense->amount, 2, ',', '.') }}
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
                            <td class="text-muted">User</td>
                            <td class="text-end">{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Updated At</td>
                            <td class="text-end">
                                {{ $expense->updated_at->format('d F Y H:i:s') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="alert alert-success mt-4">
                <strong>✓ Pengeluaran Terdata!</strong> Saldo wallet Anda telah dikurangi.
            </div>

            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('expenses.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
                @if(!$expense->trashed())
                    <a href="{{ route('expenses.create') }}" class="btn btn-outline-danger">
                        <i class="fas fa-plus"></i> Catat Pengeluaran Lain
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
