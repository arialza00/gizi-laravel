@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Data Kunjungan</h1>
    <a href="{{ route('kunjungan.create') }}" class="btn btn-primary mb-3">Tambah</a>
    <table id="kunjunganTable" class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Balita</th>
                <th>Kader</th>
                <th>BB (kg)</th>
                <th>TB (cm)</th>
                <th>Status Gizi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kunjungan as $k)
            <tr>
                <td>{{ $k->tgl_kunjungan }}</td>
                <td>{{ $k->balita->nama_balita }}</td>
                <td>{{ $k->kader->nama_kader }}</td>
                <td>{{ $k->berat_badan }}</td>
                <td>{{ $k->tinggi_badan }}</td>
                <td>{{ $k->status_gizi }}</td>
                <td>
                    <a href="{{ route('kunjungan.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('kunjungan.destroy', $k->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
$(document).ready(function() {
    $('#kunjunganTable').DataTable();
});
</script>
@endsection
