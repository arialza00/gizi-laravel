@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4">
    <form action="{{ route('kunjungan.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md space-y-4">
        @csrf

        <!-- Tanggal Kunjungan -->
        <div>
            <label for="tgl_kunjungan" class="block text-sm font-medium text-gray-700">Tanggal Kunjungan</label>
            <input type="date" id="tgl_kunjungan" name="tgl_kunjungan" 
                value="{{ now()->toDateString() }}"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
        </div>

        <!-- Balita -->
        <div>
            <label for="id_balita" class="block text-sm font-medium text-gray-700">Nama Balita</label>
            <select id="id_balita" name="id_balita" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                <option value="">Pilih Balita</option>
                @foreach($balita as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_balita }}</option>
                @endforeach
            </select>
        </div>

        <!-- Kader -->
        <div>
            <label for="id_kader" class="block text-sm font-medium text-gray-700">Nama Kader</label>
            <select id="id_kader" name="id_kader" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                <option value="">Pilih Kader</option>
                @foreach($kader as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kader }}</option>
                @endforeach
            </select>
        </div>

        <!-- Berat Badan -->
        <div>
            <label for="berat_badan" class="block text-sm font-medium text-gray-700">Berat Badan (kg)</label>
            <input type="number" id="berat_badan" name="berat_badan" step="0.1" min="0"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
        </div>

        <!-- Tinggi Badan -->
        <div>
            <label for="tinggi_badan" class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
            <input type="number" id="tinggi_badan" name="tinggi_badan" step="0.1" min="0"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
        </div>

        <!-- Status Gizi -->
        <div>
            <label for="status_gizi" class="block text-sm font-medium text-gray-700">Status Gizi</label>
            <select id="status_gizi" name="status_gizi" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                <option value="">Pilih Status</option>
                <option value="Gizi Baik">Gizi Baik</option>
                <option value="Gizi Kurang">Gizi Kurang</option>
                <option value="Gizi Lebih">Gizi Lebih</option>
                <option value="Gizi Buruk">Gizi Buruk</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" 
                class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-700">
                Simpan Data Kunjungan
            </button>
        </div>
    </form>
</div>

@endsection