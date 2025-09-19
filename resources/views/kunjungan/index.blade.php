@extends('layouts.app')
@section('content')
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <h1 class="text-xl sm:text-2xl font-bold">Data Kunjungan</h1>
        
        <button id="openModalBtn"
            class="relative z-10 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white shadow hover:bg-indigo-700">
            + Tambah Kunjungan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table id="kunjunganTable" class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700">
                    <th class="px-3 py-2 text-left">Tanggal</th>
                    <th class="px-3 py-2 text-left">Balita</th>
                    <th class="px-3 py-2 text-left">Kader</th>
                    <th class="px-3 py-2 text-left">TB (cm)</th>
                    <th class="px-3 py-2 text-left">BB (kg)</th>
                    <th class="px-3 py-2 text-center">Status Gizi</th>
                    <th class="px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Modal sample slot (use your existing form if you want) --}}
<div id="modalForm" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-2xl rounded-2xl bg-white dark:bg-gray-900 p-4 sm:p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 id="modalTitle" class="text-lg font-semibold">Tambah Kunjungan</h2>
            <button class="hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800" onclick="toggleModal(false)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="kunjunganForm" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <input type="hidden" id="kunjunganId" name="id">
            <div>
                <label class="block text-sm mb-1">Tanggal Kunjungan</label>
                <input type="date" id="tgl_kunjungan" name="tgl_kunjungan" max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" value="{{ $today }}" class="w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
            </div>
            <div>
                <label class="block text-sm mb-1">Balita</label>
                <select id="id_balita" name="id_balita" class="w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
                    @foreach($balita as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_balita }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Kader</label>
                <select id="id_kader" name="id_kader" class="w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
                    @foreach($kader as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kader }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Berat Badan (kg)</label>
                <input type="number" step="0.1" min="0" id="berat_badan" name="berat_badan" class="w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
            </div>
            <div>
                <label class="block text-sm mb-1">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" min="0" id="tinggi_badan" name="tinggi_badan" class="w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
            </div>

            <div>
                <label class="block text-sm mb-1">BMI</label>
                <input type="number" readonly step="0.1" min="0" id="bmi" name="bmi" class="w-full rounded-md border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 shadow-sm">
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                <button type="button" id="btnClose" class="rounded-lg px-4 py-2 bg-gray-200 dark:bg-gray-800" onclick="toggleModal(false)">Batal</button>
                <button type="submit" class="rounded-lg px-4 py-2 bg-indigo-600 text-white hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    let table = $('#kunjunganTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("kunjungan.index") }}',
        responsive: true,
        pagingType: "simple_numbers", // simple pagination
        language: {
            paginate: {
                previous: "←",
                next: "→"
            }
        },
        columns: [
            { data: 'tgl_kunjungan', name: 'tgl_kunjungan' },
            { data: 'balita.nama_balita', name: 'balita.nama_balita' },
            { data: 'kader.nama_kader', name: 'kader.nama_kader' },
            { data: 'tinggi_badan', name: 'tinggi_badan' },
            { data: 'berat_badan', name: 'berat_badan' },
            { data: 'status_gizi', name: 'status_gizi', className: 'text-center' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        dom: '<"flex justify-between items-center p-2"lf>t<"flex justify-between items-center p-2"ip>', 
    });

    $('#kunjunganTable').on('draw.dt', function () {
        // Add Tailwind classes to pagination
        $('.dataTables_paginate').addClass('flex justify-end mt-4');
        $('.dataTables_paginate a').addClass('px-3 py-1 border rounded mx-1 text-gray-700 hover:bg-gray-200');
        $('.dataTables_paginate .current').addClass('bg-blue-500 text-white');
    });

    function hitungBMI() {
        let berat = parseFloat($("#berat_badan").val());
        let tinggi = parseFloat($("#tinggi_badan").val()) / 100; // cm ke meter

        if (berat > 0 && tinggi > 0) {
            let bmi = (berat / (tinggi * tinggi)).toFixed(2);
            $("#bmi").val(bmi);
        } else {
            $("#bmi").val("");
        }
    }

    $("#berat_badan, #tinggi_badan").on("input", hitungBMI);
    // Open Modal for Create
    $('#openModalBtn').on('click', function() {
        $('#modalTitle').text('Tambah Kunjungan');
        $('#kunjunganForm')[0].reset();
        $('#formMethod').val('POST');
        $('#kunjunganId').val('');
        $('#modalForm').removeClass('hidden').addClass('flex');
    });

    // Close Modal
    $('#btnClose').on('click', function() {
        $('#modalForm').addClass('hidden').removeClass('flex');
    });

    // Submit Form (Create / Update)
    $('#kunjunganForm').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        let id = $('#kunjunganId').val();
        let url = id ? '/kunjungan/' + id : '/kunjungan';
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            success: function(response) {
                $('#modalForm').addClass('hidden');
                table.ajax.reload();
                alert('Data berhasil disimpan!');
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // Edit Kunjungan
    $(document).on('click', '.editBtn', function() {
        let id = $(this).data('id');
        $.get('/kunjungan/' + 'edit/' + id, function(data) {
            $('#modalTitle').text('Edit Kunjungan');
            $('#formMethod').val('PUT');
            $('#kunjunganId').val(data.id);
            $('#tgl_kunjungan').val(data.tgl_kunjungan  ?? new Date().toISOString().split('T')[0]);
            $('#id_balita').val(data.id_balita);
            $('#id_kader').val(data.id_kader);
            $('#berat_badan').val(data.berat_badan);
            $('#tinggi_badan').val(data.tinggi_badan);
            $('#modalForm').removeClass('hidden').addClass('flex');
        });
    });

    // Delete Kunjungan
    $(document).on('click', '.deleteBtn', function() {
        if (confirm('Hapus data ini?')) {
            let id = $(this).data('id');
            $.ajax({
                url: '/kunjungan/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    table.ajax.reload();
                    alert('Data berhasil dihapus!');
                }
            });
        }
    });
});
</script>
@endpush

@endsection