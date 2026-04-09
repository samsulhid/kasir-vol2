@extends('main')
@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ================= STYLE ================= --}}
<style>
/* ================= DASHBOARD ================= */
.dashboard-title {
    font-weight: 700;
    font-size: 26px;
    color: #111;
}

/* CARD */
.dashboard-card {
    border: none;
    border-radius: 18px;
    padding: 20px;
    background: #ffffff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

/* TITLE CARD */
.card-title-custom {
    font-size: 16px;
    font-weight: 600;
    color: #444;
    margin-bottom: 15px;
    text-align: center;
}

/* KASIR BOX */
.summary-box {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: white;
    border-radius: 20px;
    padding: 30px;
}

.summary-box h2 {
    font-size: 40px;
    font-weight: bold;
}

.summary-box p {
    margin: 5px 0;
    opacity: 0.9;
}

/* SMALL TEXT */
.small-text {
    font-size: 12px;
    opacity: 0.8;
}
</style>

{{-- ================= ADMIN ================= --}}
@if (Auth::user()->role == 'admin')
<div class="container mt-5">
    <h1 class="text-center mb-4 dashboard-title">Dashboard Admin</h1>

    <div class="row g-4">
        <!-- Bar Chart -->
        <div class="col-md-8">
            <div class="dashboard-card">
                <div class="card-title-custom">Jumlah Penjualan</div>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="card-title-custom">Persentase Produk</div>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================= KASIR ================= --}}
@if (Auth::user()->role == 'kasir')
<div class="container mt-5">
    <div class="dashboard-card text-center">

        <h4 class="mb-4">Dashboard Kasir</h4>

        <div class="summary-box">
            <h6>Total Penjualan Hari Ini</h6>
            <h2>{{ $count }}</h2>

            <p>Member: {{ $member }}</p>
            <p>Non Member: {{ $nonMember }}</p>

            <p class="small-text mt-3">
                @if ($updated && $updated->created_at)
                    Update: {{ $updated->created_at->format('d-m-Y H:i:s') }}
                @else
                    Tidak ada transaksi hari ini
                @endif
            </p>
        </div>

    </div>
</div>
@endif

{{-- ================= CHART JS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// ================= BAR CHART =================
const barCtx = document.getElementById('barChart');
if (barCtx) {
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($barChartLabels ?? []) !!},
            datasets: [{
                label: 'Jumlah Penjualan',
                data: {!! json_encode($barChartData ?? []) !!},
                backgroundColor: 'rgba(79, 70, 229, 0.6)',
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#555'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// ================= PIE CHART =================
const pieCtx = document.getElementById('pieChart');
if (pieCtx) {
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($pieChartLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($pieChartData ?? []) !!},
                backgroundColor: [
                    '#6366f1',
                    '#22c55e',
                    '#f59e0b',
                    '#ef4444',
                    '#06b6d4',
                    '#a855f7'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}
</script>

@endsection