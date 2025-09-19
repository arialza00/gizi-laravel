@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="p-4 bg-white rounded-lg shadow flex items-center justify-between">
            <div>
                <h5 class="text-gray-500 text-sm">Total Balita</h5>
                <h2 class="text-2xl font-bold">{{ $totalBalita }}</h2>
            </div>
            <div class="p-3 bg-indigo-100 text-indigo-600 rounded-full">
                👶
            </div>
        </div>

        <div class="p-4 bg-white rounded-lg shadow flex items-center justify-between">
            <div>
                <h5 class="text-gray-500 text-sm">Total Kunjungan</h5>
                <h2 class="text-2xl font-bold">{{ $totalKunjungan }}</h2>
            </div>
            <div class="p-3 bg-green-100 text-green-600 rounded-full">
                📅
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="p-6 bg-white rounded-lg shadow">
        <h5 class="text-lg font-semibold mb-4">Grafik Berat Badan Balita</h5>
        <canvas id="beratChart" class="w-full h-64"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('beratChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($tanggal) !!}, // tanggal
            datasets: [{
                label: 'Berat Badan (kg)',
                data: {!! json_encode($berat) !!},   // nilai
                borderColor: 'blue',
                backgroundColor: 'rgba(59,130,246,0.2)',
                fill: true,
                tension: 0.3
            }]
        }
    });
}
</script>
@endsection
