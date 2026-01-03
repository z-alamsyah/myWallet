@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Kategori Pengeluaran</h2>
                <a href="{{ route('expense-groups.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="text-muted">Saldo Saat Ini</h6>
                    <h3 class="text-primary">Rp {{ number_format($wallet->balance, 2, ',', '.') }}</h3>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Kategori</h6>
                    <h4>{{ $expenseGroups->count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daftar Kategori</h5>
                </div>
                <div class="card-body">
                    @if($expenseGroups->count() > 0)
                        <div class="row">
                            @foreach($expenseGroups as $group)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title mb-0">
                                                    <span class="badge bg-info">{{ $group->name }}</span>
                                                </h6>
                                                @if($group->expenses_count == 0)
                                                    <form 
                                                        method="POST" 
                                                        action="{{ route('expense-groups.destroy', $group->id) }}" 
                                                        class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus kategori {{ $group->name }}?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            
                                            <p class="card-text small text-muted mb-2">
                                                {{ $group->description ?? 'Tidak ada deskripsi' }}
                                            </p>
                                            
                                            <hr>
                                            
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <small class="text-muted">Jumlah Transaksi</small>
                                                    <div class="fw-bold">{{ $group->expenses_count }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Total Pengeluaran</small>
                                                    <div class="fw-bold text-danger">
                                                        Rp {{ number_format($group->expenses_sum_amount ?? 0, 2, ',', '.') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-3">Belum ada kategori pengeluaran</p>
                            <a href="{{ route('expense-groups.create') }}" class="btn btn-primary">
                                Buat Kategori Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
