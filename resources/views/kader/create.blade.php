<form action="{{ route('kunjungan.store') }}" method="POST">
    @csrf

    <label for="tgl_kunjungan">Tanggal Kunjungan</label>
    <input type="date" name="tgl_kunjungan" required>

    <label for="id_balita">Balita</label>
    <select name="id_balita" required>
        @foreach($balita as $b)
            <option value="{{ $b->id }}">{{ $b->nama_balita }}</option>
        @endforeach
    </select>

    <label for="id_kader">Kader</label>
    <select name="id_kader" required>
        @foreach($kader as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kader }}</option>
        @endforeach
    </select>

    <label for="berat_badan">Berat Badan (kg)</label>
    <input type="number" name="berat_badan" step="0.1" required>

    <label for="tinggi_badan">Tinggi Badan (cm)</label>
    <input type="number" name="tinggi_badan" step="0.1" required>

    <label for="status_gizi">Status Gizi</label>
    <input type="text" name="status_gizi" required>

    <button type="submit">Simpan</button>
</form>
