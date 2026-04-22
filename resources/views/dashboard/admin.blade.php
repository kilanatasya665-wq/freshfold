@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')@stop

@section('css')
<style>
:root {
    --primary: #3b82f6;
    --soft-blue: #eff6ff;
    --text-dark: #1e293b;
}

/* CARD */
.card {
    border: none !important;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

/* TITLE */
h4 {
    font-weight: 600;
    color: var(--text-dark);
}

/* ICON */
.icon-box {
    border-radius: 10px;
    padding: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* NOTIF */
.notif-item {
    border-left: 4px solid transparent;
    transition: .2s;
}
.notif-item:hover {
    transform: translateX(4px);
}

.notif-item.proses  { border-color: #f59e0b; background: #fffbeb; }
.notif-item.selesai { border-color: #10b981; background: #ecfdf5; }
.notif-item.diambil { border-color: #6366f1; background: #eef2ff; }

/* MENU */
.menu-card {
    transition: .2s;
}
.menu-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.06);
}
</style>
@stop

@section('content')
<div class="py-3">

  <!-- HEADER -->
  <div class="d-flex justify-content-between mb-4">
    <div>
      <span class="badge bg-primary mb-2">Admin</span>
      <h4>Dashboard</h4>
    </div>
    <small class="text-muted">
      {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMM YYYY') }}
    </small>
  </div>

  <!-- STATS -->
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
          <div class="icon-box" style="background: var(--soft-blue)">
            <i class="fas fa-file-alt text-primary"></i>
          </div>
        </div>

        <div style="font-size:26px;font-weight:600;">
          {{ number_format(\App\Models\Transaksi::count()) }}
        </div>

        <div class="text-muted">Total Transaksi</div>

        <div class="mt-3" style="height:4px;background:#eee;border-radius:4px;">
          <div style="width:70%;height:100%;background:var(--primary);border-radius:4px;"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- CHART & NOTIF -->
  <div class="row g-3 mb-4">

    <!-- CHART -->
    <div class="col-md-7">
      <div class="card p-3">
        <h6 class="mb-3">Transaksi 7 Hari Terakhir</h6>
        <canvas id="chartTransaksi"></canvas>
      </div>
    </div>

    <!-- NOTIF -->
    <div class="col-md-5">
      <div class="card p-3">
        <h6 class="mb-3">Notifikasi</h6>

        @php
        $notifs = \App\Models\Transaksi::with('service')->latest()->take(5)->get();
        @endphp

        @forelse ($notifs as $notif)
        <div class="notif-item {{ $notif->status }} p-2 mb-2 rounded">
          <div class="d-flex justify-content-between">
            <strong>{{ $notif->service->nama_layanan ?? 'Transaksi' }}</strong>
            <small>{{ $notif->created_at->diffForHumans() }}</small>
          </div>
          <small>
            Rp {{ number_format($notif->total, 0, ',', '.') }} -
            {{ ucfirst($notif->status) }}
          </small>
        </div>
        @empty
        <div class="text-center text-muted">Belum ada data</div>
        @endforelse

      </div>
    </div>

  </div>

  <!-- MENU -->
  <div class="row g-3">
    @foreach([
      ['route'=>'transaksi.index','title'=>'Transaksi','sub'=>'Kelola transaksi','icon'=>'fa-file-alt'],
      ['route'=>'laporan.index','title'=>'Laporan','sub'=>'Data laporan','icon'=>'fa-chart-bar'],
      ['route'=>'service.index','title'=>'Service','sub'=>'Data layanan','icon'=>'fa-cogs'],
    ] as $m)
    <div class="col-md-4">
      <a href="{{ route($m['route']) }}" class="menu-card d-flex gap-3 p-3 bg-white rounded text-decoration-none">
        <div class="icon-box bg-light">
          <i class="fas {{ $m['icon'] }}"></i>
        </div>
        <div>
          <div style="font-weight:500;color:#1e293b">{{ $m['title'] }}</div>
          <small class="text-muted">{{ $m['sub'] }}</small>
        </div>
      </a>
    </div>
    @endforeach
  </div>

</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@php
$labels = [];
$data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = \Carbon\Carbon::now()->subDays($i);
    $labels[] = $date->format('D');
    $data[] = \App\Models\Transaksi::whereDate('created_at', $date)->count();
}
@endphp

const ctx = document.getElementById('chartTransaksi').getContext('2d');

const gradient = ctx.createLinearGradient(0, 0, 0, 200);
gradient.addColorStop(0, 'rgba(59,130,246,0.4)');
gradient.addColorStop(1, 'rgba(59,130,246,0.05)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            data: {!! json_encode($data) !!},
            fill: true,
            backgroundColor: gradient,
            borderColor: '#3b82f6',
            tension: 0.4
        }]
    },
    options: {
        plugins: { legend: { display: false }},
        scales: {
            x: { grid: { display: false }},
            y: { grid: { color: '#f1f5f9' }}
        }
    }
});
</script>
@stop