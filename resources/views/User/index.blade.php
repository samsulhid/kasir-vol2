@extends('main')
@section('title', 'User - My Website')
@section('breadcrumb', 'User')
@section('page-title', 'Daftar User')

@section('content')

{{-- ================= STYLE ================= --}}
<style>
/* CARD */
.user-card {
    border: none;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.user-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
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

/* BADGE ROLE */
.role-admin {
    background: #dbeafe;
    color: #1e40af;
}

.role-kasir {
    background: #dcfce7;
    color: #166534;
}

/* BUTTON */
.btn-primary {
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 14px;
}

/* DROPDOWN */
.dropdown-menu {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}
</style>

<div class="container my-4">
    <div class="card user-card">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold mb-0">User List</h5>

                <a class="btn btn-primary" href="{{ route('users.create') }}">
                    + Tambah User
                </a>
            </div>

            {{-- TABLE --}}
            <table class="table align-middle">
                <thead>
                    <tr class="text-center">
                        <th>#</th>
                        <th>Email</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $index => $user)

                    @php
                        $roleClass = $user->role == 'admin' ? 'role-admin' : 'role-kasir';
                    @endphp

                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>

                        <td class="text-center">{{ $user->email }}</td>

                        <td class="text-center fw-semibold">
                            {{ $user->name }}
                        </td>

                        <td class="text-center">
                            <span class="badge px-3 py-2 {{ $roleClass }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-light border-0"
                                        data-bs-toggle="dropdown">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>

                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('users.edit', $user->id) }}">
                                            Edit
                                        </a>
                                    </li>

                                    @unless($user->id === auth()->user()->id)
                                    <li>
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </li>
                                    @endunless
                                </ul>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Data user kosong
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection