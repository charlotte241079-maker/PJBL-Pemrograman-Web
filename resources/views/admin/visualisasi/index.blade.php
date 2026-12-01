
@extends('layouts.app')

@section('title', 'Visualisasi Data - UMKMHub')
@section('page-heading', 'Visualisasi Data')

@section('content')
<div class="container-fluid visualization-page">

    {{-- HEADER --}}
    <div class="visual-header">
        <div>
            <span class="visual-eyebrow">ADMIN ANALYTICS</span>
            <h2>Visualisasi Data UMKM</h2>
            <p>Pantau perkembangan dan persebaran UMKM yang terhubung dengan UMKMHub.</p>
        </div>

        <div class="visual-header-icon">
            <i class="bi bi-bar-chart-line"></i>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <span>Total UMKM</span>
                    <h3>{{ number_format($totalUmkm, 0, ',', '.') }}</h3>
                    <small>Seluruh pendaftaran</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-patch-check"></i>
                </div>
                <div>
                    <span>Disetujui</span>
                    <h3>{{ number_format($totalApproved, 0, ',', '.') }}</h3>
                    <small>UMKM aktif terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon yellow">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <span>Menunggu</span>
                    <h3>{{ number_format($totalPending, 0, ',', '.') }}</h3>
                    <small>Menunggu persetujuan</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <span>Ditolak</span>
                    <h3>{{ number_format($totalRejected, 0, ',', '.') }}</h3>
                    <small>Pendaftaran ditolak</small>
                </div>
            </div>
        </div>

    </div>

    {{-- GRAFIK JENIS USAHA --}}
    <div class="row g-4">

        <div class="col-lg-5">
            <div class="chart-card h-100">
                <div class="chart-heading">
                    <div>
                        <h5>Distribusi Jenis Usaha</h5>
                        <p>Perbandingan kategori usaha yang terdaftar.</p>
                    </div>
                    <span class="chart-icon">
                        <i class="bi bi-pie-chart"></i>
                    </span>
                </div>

                @if(count($businessLabels) > 0)
                    <div class="chart-container donut-container">
                        <canvas id="businessChart"></canvas>
                    </div>
                @else
                    <div class="empty-chart">
                        <i class="bi bi-pie-chart"></i>
                        <p>Belum ada data jenis usaha.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- GRAFIK PERTUMBUHAN --}}
        <div class="col-lg-7">
            <div class="chart-card h-100">
                <div class="chart-heading">
                    <div>
                        <h5>Pertumbuhan UMKM</h5>
                        <p>Jumlah pendaftaran UMKM berdasarkan bulan.</p>
                    </div>

                    <form method="GET" action="{{ route('admin.visualisasi.index') }}">
                        <select name="year" class="form-select year-select"
                                onchange="this.form.submit()">
                            @foreach($years as $year)
                                <option value="{{ $year }}"
                                    {{ $selectedYear == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="chart-container growth-container">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="visual-note mt-4">
        <i class="bi bi-info-circle"></i>
        <div>
            <strong>Tentang visualisasi data</strong>
            <p>
                Grafik distribusi menampilkan seluruh UMKM berdasarkan jenis usaha.
                Grafik pertumbuhan menghitung seluruh pendaftaran berdasarkan tanggal
                pembuatan data, tanpa membedakan status persetujuan.
            </p>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
.visualization-page {
    padding-top: 8px !important;
    padding-bottom: 25px;
    color: #3e4038;
}

.visual-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px 25px;
    background: #f3f1eb;
    border-radius: 16px;
    margin-bottom: 22px;
}

.visual-eyebrow {
    color: #8b7657;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.4px;
}

.visual-header h2 {
    color: #394b3d;
    font-size: 25px;
    font-weight: 750;
    margin: 5px 0;
}

.visual-header p {
    color: #85857d;
    font-size: 13px;
    margin: 0;
}

.visual-header-icon {
    width: 54px;
    height: 54px;
    background: #e3e9df;
    color: #557457;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    flex-shrink: 0;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 19px;
    height: 100%;
    background: #fff;
    border: 1px solid #eeece6;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
}

.stat-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-size: 20px;
    flex-shrink: 0;
}

.stat-icon.green { background: #e9efe8; color: #557457; }
.stat-icon.blue { background: #e8eff5; color: #587b9b; }
.stat-icon.yellow { background: #fbf1dc; color: #ad853d; }
.stat-icon.red { background: #f7e9e5; color: #a65d50; }

.stat-card span {
    display: block;
    color: #85857d;
    font-size: 11px;
    font-weight: 600;
}

.stat-card h3 {
    color: #394b3d;
    font-size: 24px;
    font-weight: 750;
    margin: 3px 0;
}

.stat-card small {
    color: #a09f96;
    font-size: 10px;
}

.chart-card {
    padding: 22px;
    background: #fff;
    border: 1px solid #eeece6;
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
}

.chart-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.chart-heading h5 {
    color: #394b3d;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 5px;
}

.chart-heading p {
    color: #92928a;
    font-size: 11px;
    margin: 0;
}

.chart-icon {
    width: 36px;
    height: 36px;
    background: #e9efe8;
    color: #557457;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chart-container {
    position: relative;
    width: 100%;
}

.donut-container {
    height: 300px;
    max-width: 390px;
    margin: 0 auto;
}

.growth-container {
    height: 300px;
}

.year-select {
    min-width: 105px;
    border: 1px solid #eeece6;
    background: #f7f6f2;
    color: #394b3d;
    font-size: 12px;
    border-radius: 8px;
}

.empty-chart {
    height: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #aaa99f;
}

.empty-chart i {
    font-size: 35px;
    margin-bottom: 10px;
}

.empty-chart p {
    font-size: 12px;
}

.visual-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    background: #f3f1eb;
    border-radius: 11px;
    color: #557457;
}

.visual-note > i {
    font-size: 18px;
    margin-top: 1px;
}

.visual-note strong {
    display: block;
    color: #394b3d;
    font-size: 12px;
    margin-bottom: 4px;
}

.visual-note p {
    color: #85857d;
    font-size: 11px;
    margin: 0;
    line-height: 1.6;
}

@media (max-width: 767px) {
    .visual-header {
        padding: 16px 18px;
    }

    .visual-header h2 {
        font-size: 21px;
    }

    .chart-card {
        padding: 17px;
    }

    .donut-container,
    .growth-container {
        height: 260px;
    }

    .stat-card {
        padding: 15px;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const businessCanvas = document.getElementById('businessChart');
    const growthCanvas = document.getElementById('growthChart');

    const businessLabels = @json($businessLabels);
    const businessData = @json($businessData);

    const growthLabels = @json($growthLabels);
    const growthData = @json($growthData);

    const palette = [
        '#557457',
        '#8b7657',
        '#b6a17b',
        '#7893a3',
        '#c58c72',
        '#9b9b79',
        '#a7b9a0',
        '#d0b68c'
    ];

    // GRAFIK DONAT JENIS USAHA
    if (businessCanvas) {
        new Chart(businessCanvas, {
            type: 'doughnut',
            data: {
                labels: businessLabels,
                datasets: [{
                    data: businessData,
                    backgroundColor: businessLabels.map(
                        (_, index) => palette[index % palette.length]
                    ),
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 17,
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label + ': ' +
                                    context.parsed + ' UMKM';
                            }
                        }
                    }
                }
            }
        });
    }

    // GRAFIK GARIS PERTUMBUHAN UMKM
    if (growthCanvas) {
        new Chart(growthCanvas, {
            type: 'line',
            data: {
                labels: growthLabels,
                datasets: [{
                    label: 'Pendaftaran UMKM',
                    data: growthData,
                    borderColor: '#557457',
                    backgroundColor: 'rgba(85, 116, 87, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#557457',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.parsed.y + ' UMKM mendaftar';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        },
                        grid: {
                            color: '#f0efe9'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush