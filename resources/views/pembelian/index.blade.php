@extends('main')
@section('title', 'Penjualan')
@section('breadcrumb', 'Penjualan')
@section('page-title', 'Daftar Penjualan')

@section('content')

{{-- ================= STYLE ================= --}}
<style>
/* CARD */
.sales-card {
    border: none;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

/* TABLE */
.table {
    border-collapse: separate;
    border-spacing: 0 10px;
}

.table thead th {
    border: none;
    font-size: 13px;
    color: #777;
    font-weight: 600;
}

.table tbody tr {
    background: #f9fafb;
    transition: 0.2s;
}

.table tbody tr:hover {
    background: #eef2ff;
}

/* BUTTON */
.btn {
    border-radius: 10px;
}

/* SEARCH */
.search-input {
    border-radius: 50px;
    padding: 6px 15px;
}

/* DROPDOWN */
.dropdown-menu {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* BADGE */
.badge-custom {
    padding: 6px 10px;
    border-radius: 10px;
    font-size: 12px;
}

/* MODAL */
.modal-content {
    border-radius: 16px;
    border: none;
}
</style>

<div class="container my-4">
    <div class="card sales-card">
        <div class="card-body p-4">

            {{-- ================= HEADER ================= --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

                {{-- SEARCH --}}
                <form method="GET" action="{{ route('pembelians.index') }}" class="d-flex">
                    <input type="hidden" name="limit" value="{{ request('limit', 10) }}">
                    <input type="text" name="search"
                        class="form-control form-control-sm search-input"
                        placeholder="Search transaksi..."
                        value="{{ request('search') }}">
                </form>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    {{-- LIMIT --}}
                    <form method="GET" action="{{ route('pembelians.index') }}">
                        <select name="limit" class="form-select form-select-sm"
                                onchange="this.form.submit()">
                            @foreach([10,25,50,100] as $val)
                            <option value="{{ $val }}"
                                {{ request('limit') == $val ? 'selected' : '' }}>
                                {{ $val }}
                            </option>
                            @endforeach
                        </select>
                    </form>

                    {{-- EXPORT --}}
                    @if (Auth::user()->role == 'kasir')
                    <div class="dropdown">
                        <button class="btn btn-secondary btn-sm dropdown-toggle"
                                data-bs-toggle="dropdown">
                            Export
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('formatexcel') }}">
                                    Export Excel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('formatpdf', ['id'=>'all']) }}">
                                    Export PDF
                                </a>
                            </li>
                        </ul>
                    </div>

                    <a class="btn btn-primary btn-sm"
                       href="{{ route('pembelians.create') }}">
                        + Tambah
                    </a>
                    @endif

                </div>
            </div>

            {{-- ================= TABLE ================= --}}
            <table class="table align-middle">
                <thead>
                    <tr class="text-center">
                        <th>#</th>
                        <th>Invoice Number</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Penjualan</th>
                        <th>Total Harga</th>
                        <th>Kasir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $id = ($transaction->currentPage() - 1) * $transaction->perPage();
                    @endphp

                    @forelse ($transaction as $key => $item)
                    <tr>
                        <td class="text-center">{{ $id + $key + 1 }}</td>

                        <td class="text-center fw-semibold">
                            {{ $item->invoice_number }}
                        </td>

                        <td class="text-center">
                            @if ($item->member)
                                <span class="badge bg-success badge-custom">
                                    {{ $item->member->name }}
                                </span>
                            @else
                                <span class="badge bg-secondary badge-custom">
                                    Non Member
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td class="text-center fw-bold">
                            Rp {{ number_format($item->total_price,0,',','.') }}
                        </td>

                        <td class="text-center">
                            {{ $item->user->name }}
                        </td>

                        <td class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-light border-0"
                                        data-bs-toggle="dropdown">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>

                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetail{{ $item->id }}">
                                            Lihat
                                        </button>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('formatpdf',$item->id) }}">
                                            Download
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data penjualan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $transaction->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

{{-- ================= MODAL ================= --}}
@foreach ($transaction as $item)
<div class="modal fade" id="modalDetail{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Penjualan</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <p>Status:
                        <strong>{{ $item->member ? 'Member' : 'Non Member' }}</strong>
                    </p>
                    <p>No HP: {{ $item->member->phone_number ?? '-' }}</p>
                    <p>Poin: {{ $item->poin ?? '-' }}</p>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($item->details as $detail)
                        <tr>
                            <td>{{ $detail->product->name }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td>Rp {{ number_format($detail->product->price,0,',','.') }}</td>
                            <td>Rp {{ number_format($detail->qty * $detail->product->price,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total</strong></td>
                            <td><strong>Rp {{ number_format($item->total_price,0,',','.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>

                <small class="text-muted">
                    Dibuat: {{ $item->created_at }} <br>
                    Oleh: {{ $item->user->name }}
                </small>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@endforeach

@endsection