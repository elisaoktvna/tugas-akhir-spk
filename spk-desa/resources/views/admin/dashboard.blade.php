@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
        <div class="info-stats4">
            <div class="info-icon">
                <i class="icon-user1"></i>
            </div>
            <div class="sale-num">
                <h3>{{ $countUser }}</h3>
                <p>Pengguna</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
        <div class="info-stats4">
            <div class="info-icon">
                <i class="icon-server"></i>
            </div>
            <div class="sale-num">
                <h3>{{ $countWarga }}</h3>
                <p>Data Warga</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
        <div class="info-stats4">
            <div class="info-icon">
                <i class="icon-verified_user"></i>
            </div>
            <div class="sale-num">
                <h3>{{ $countVerif }}</h3>
                <p>Dokumen Terverifikasi</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
        <div class="info-stats4">
            <div class="info-icon">
                <i class="icon-bar-chart"></i>
            </div>
            <div class="sale-num">
                <h3>{{ $countRanking }}</h3>
                <p>Hasil Perangkingan</p>
            </div>
        </div>
    </div>
</div>

{{-- Grafik: Verifikasi Dokumen dan Hasil Perangkingan --}}
<div class="row gutters mt-4">
    <div class="col-xl-6 col-md-6 col-sm-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6 class="card-title mb-0">Verifikasi Dokumen</h6>
            </div>
            <div class="card-body text-center">
                <div style="max-width: 300px; margin: 0 auto;">
                    <canvas id="verifikasiPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 col-sm-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6 class="card-title mb-0">Hasil Perangkingan</h6>
            </div>
            <div class="card-body">
                <canvas id="peringkatBarChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pie Chart Verifikasi Dokumen
    const ctx1 = document.getElementById('verifikasiPieChart').getContext('2d');
    new Chart(ctx1, {
        type: 'pie',
        data: {
            labels: ['Terverifikasi', 'Menunggu', 'Ditolak'],
            datasets: [{
                label: 'Jumlah',
                // Data dinamis dari controller
                data: [{{ $countVerif }}, {{ $countPending }}, {{ $countTolak }}],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 53, 69, 0.7)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 1,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Bar Chart Hasil Perangkingan
    const ctx2 = document.getElementById('peringkatBarChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Layak', 'Tidak Layak'],
            datasets: [{
                label: 'Jumlah Warga',
                // Data dinamis dari controller
                data: [{{ $chartLayak }}, {{ $chartTidakLayak }}],
                backgroundColor: [
                    'rgba(0, 123, 255, 0.7)',
                    'rgba(108, 117, 125, 0.7)'
                ],
                borderColor: [
                    'rgba(0, 123, 255, 1)',
                    'rgba(108, 117, 125, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 10
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endpush
