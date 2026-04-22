@extends('adminlte::page')

@section('title', 'Super Admin Dashboard')

@section('content_header')
@stop

@section('content')
<style>
    /* Custom CSS untuk mempercantik tampilan */
    .stat-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none !important;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }
    .nav-card {
        transition: all 0.2s ease-in-out;
        border: 1px solid #f0f0f0 !important;
    }
    .nav-card:hover {
        background-color: #f8f9fa !important;
        border-color: #e0e0e0 !important;
        transform: scale(1.02);
    }
    .icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
    }
</style>

<div class="py-4 px-2">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge" style="background:#EEEDFE; color:#635BFF; font-weight: 600; padding: 5px 12px;">
                    <i class="fas fa-shield-alt mr-1"></i> Super Admin
                </span>
            </div>
            <h3 class="fw-bold mb-0" style="color: #1a202c;">Overview Dashboard</h3>
            <p class="text-muted small mb-0">Selamat datang kembali, berikut ringkasan data hari ini.</p>
        </div>
        <div class="text-right d-none d-md-block">
            <div class="text-dark fw-bold" style="font-size: 1.1rem;">{{ \Carbon\Carbon::now()->isoFormat('HH:mm') }}</div>
            <small class="text-muted">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMM YYYY') }}</small>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-5">
        @foreach([
            ['n' => \App\Models\User::count(), 'label' => 'Total User', 'trend' => 'Users', 'bg' => '#E6F1FB', 'fill' => '#378ADD', 'tc' => '#185FA5', 'icon' => 'fa-user-shield'],
            ['n' => \App\Models\Transaksi::count(), 'label' => 'Total Transaksi', 'trend' => 'Orders', 'bg' => '#EAF3DE', 'fill' => '#639922', 'tc' => '#3B6D11', 'icon' => 'fa-exchange-alt'],
            ['n' => \App\Models\Customer::count(), 'label' => 'Total Customer', 'trend' => 'Clients', 'bg' => '#FAEEDA', 'fill' => '#BA7517', 'tc' => '#854F0B', 'icon' => 'fa-user-friends'],
        ] as $s)
        <div class="col-lg-4">
            <div class="card stat-card p-4 h-100 rounded-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">{{ $s['label'] }}</div>
                        <h2 class="fw-bold mb-0" style="color: #2d3748;">{{ number_format($s['n']) }}</h2>
                    </div>
                    <div class="icon-box" style="background: {{ $s['bg'] }};">
                        <i class="fas {{ $s['icon'] }}" style="color: {{ $s['tc'] }};"></i>
                    </div>
                </div>
                <div class="mt-auto">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-muted">{{ $s['trend'] }} terdaftar</span>
                        <span class="small fw-bold" style="color: {{ $s['tc'] }}">Aktif</span>
                    </div>
                    <div class="progress" style="height: 6px; border-radius: 10px; background-color: #f0f0f0;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: 85%; background-color: {{ $s['fill'] }}; border-radius: 10px;" 
                             aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Navigation Menu Section --}}
    <div class="mb-4">
        <div class="d-flex align-items-center gap-3">
            <h5 class="fw-bold mb-0" style="color: #4a5568; white-space: nowrap;">Akses Cepat</h5>
            <div style="flex-grow: 1; height: 1px; background: #e2e8f0;"></div>
        </div>
    </div>

    <div class="row g-3">
        @foreach([
            ['route' => 'user.index',      'title' => 'Kelola User',      'sub' => 'Manajemen akun & hak akses', 'bg' => '#FEE2E2', 'ic' => 'fa-user-cog',    'ic_c' => '#991B1B'],
            ['route' => 'customer.index',  'title' => 'Kelola Customer',  'sub' => 'Database pelanggan setia',    'bg' => '#FFEDD5', 'ic' => 'fa-address-book','ic_c' => '#9A3412'],
            ['route' => 'service.index',   'title' => 'Kelola Service',   'sub' => 'Pengaturan jenis layanan',    'bg' => '#DBEAFE', 'ic' => 'fa-concierge-bell','ic_c' => '#1E40AF'],
            ['route' => 'transaksi.index', 'title' => 'Kelola Transaksi', 'sub' => 'Monitoring alur transaksi',   'bg' => '#DCFCE7', 'ic' => 'fa-file-invoice', 'ic_c' => '#166534'],
            ['route' => 'laporan.index',   'title' => 'Laporan Rekap',    'sub' => 'Analitik & performa bisnis',  'bg' => '#F3F4F6', 'ic' => 'fa-chart-pie',    'ic_c' => '#374151'],
        ] as $m)
        <div class="col-xl-4 col-md-6">
            <a href="{{ route($m['route']) }}" class="text-decoration-none">
                <div class="card nav-card p-3 rounded-3 h-100 bg-white">
                    <div class="d-flex align-items-center">
                        <div class="icon-box mr-3" style="background: {{ $m['bg'] }}; min-width: 45px; height: 45px;">
                            <i class="fas {{ $m['ic'] }}" style="color: {{ $m['ic_c'] }}; font-size: 1.1rem;"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-dark" style="font-size: 14px;">{{ $m['title'] }}</div>
                            <div class="text-muted text-truncate" style="font-size: 12px;">{{ $m['sub'] }}</div>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-light" style="font-size: 0.8rem;"></i>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

</div>
@stop