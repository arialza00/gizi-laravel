@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-4">

    <form action="{{ route('balita.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded-lg shadow-md">
        @csrf
        
        <!-- Nama Balita -->
        <div>
            <label for="nama_balita" class="block text-sm font-medium text-gray-700">Nama Balita</label>
            <input type="text" id="nama_balita" name="nama_balita" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
        </div>

        <!-- Tanggal Lahir -->
        <div>
            <label for="tgl_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
            <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ now()->toDateString() }}"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
        </div>

        <!-- Jenis Kelamin -->
        <div>
            <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                <option value="">Pilih</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <!-- Submit -->
        <div>
            <button type="submit" 
                class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-700">
                Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection