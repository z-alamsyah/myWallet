@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Riwayat Pengeluaran</h2>
                <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Catat Pengeluaran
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
                    <h6 class="text-muted">Total Pengeluaran</h6>
                    <h4 class="text-danger">Rp {{ number_format($totalExpenses, 2, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Filter Pencarian</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('expenses.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="expense_group_id" class="form-label">Kategori</label>
                            <select id="expense_group_id" name="expense_group_id" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($expenseGroups as $group)
                                    <option value="{{ $group->id }}" {{ request('expense_group_id') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">Dari Tanggal</label>
                            <input type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">Sampai Tanggal</label>
                            <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="search" class="form-label">Cari Deskripsi</label>
                            <input 
                                type="text" 
                                id="search" 
                                name="search" 
                                class="form-control" 
                                placeholder="Cari berdasarkan deskripsi..."
                                value="{{ request('search') }}"
                            >
                        </div>

                        <div class="col-md-12">
                            <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Reset Filter
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daftar Pengeluaran</h5>
                </div>
                <div class="card-body">
                    @if($expenses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Reference</th>
                                        <th>Kategori</th>
                                        <th>Deskripsi</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expenses as $expense)
                                        <tr @if($expense->trashed()) class="table-muted" @endif>
                                            <td>{{ $expense->created_at->format('d M Y H:i') }}</td>
                                            <td>
                                                <code>{{ $expense->reference }}</code>
                                                @if($expense->trashed())
                                                    <span class="badge bg-secondary ms-1">Dihapus</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $expense->expenseGroup->name }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $expense->description ?? '-' }}
                                                <br>
                                                <small class="text-muted">{{ Str::limit($expense->description, 30) }}</small>
                                            </td>
                                            <td class="text-danger fw-bold">
                                                -Rp {{ number_format($expense->amount, 2, ',', '.') }}
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    @if(!$expense->trashed())
                                                        <a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-info" title="Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form 
                                                            method="POST" 
                                                            action="{{ route('expenses.destroy', $expense->id) }}" 
                                                            class="d-inline"
                                                            onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini? Saldo akan dikembalikan.')"
                                                        >
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger" title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="text-muted">Menampilkan {{ $expenses->firstItem() }} sampai {{ $expenses->lastItem() }} dari {{ $expenses->total() }} data</span>
                            {{ $expenses->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-3">Belum ada pengeluaran yang tercatat</p>
                            <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                                Catat Pengeluaran Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
