@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <h1 class="text-xl sm:text-2xl font-bold">Data Ibu</h1>

        <!-- Add Button -->
        <button id="btnAdd" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
            Tambah Ibu
        </button>
    </div>

    <!-- DataTable -->
    <div class="overflow-x-auto">
        <table id="ibuTable" class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700">
                    <th class="px-3 py-2 text-left">ID</th>
                    <th class="px-3 py-2 text-left">Nama Ibu</th>
                    <th class="px-3 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="modalForm" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h2 class="text-xl font-semibold mb-4" id="modalTitle">Tambah Balita</h2>
        <form id="ibuForm">
            @csrf
            <input type="hidden" id="ibu_id" name="id">
            <div class="mb-3">
                <label class="block mb-1">Nama Ibu</label>
                <input type="text" name="nama_ibu" id="nama_ibu" class="w-full border rounded p-2">
            </div>
            <div class="mb-3">
                <label class="block mb-1">Alamat</label>
                <input type="text" name="alamat" id="alamat" class="w-full border rounded p-2">
            </div>
            <div class="mb-3">
                <label class="block mb-1">No. Telepon</label>
                <input type="text" name="no_telepon" id="no_telepon" class="w-full border rounded p-2">
            <div class="flex justify-end">
                <button type="button" id="btnClose" class="bg-gray-400 px-4 py-2 rounded mr-2">Tutup</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // ✅ Setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // ✅ Initialize DataTable
    let table = $('#ibuTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('ibu.index') }}",
        responsive: true,
        pagingType: "simple_numbers", // simple pagination
        language: {
            paginate: {
                previous: "←",
                next: "→"
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'nama_ibu', name: 'nama_ibu' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        dom: '<"flex justify-between items-center p-2"lf>t<"flex justify-between items-center p-2"ip>' 
    });

    // ✅ Open Modal for Create
    $('#btnAdd').click(function() {
        $('#modalTitle').text('Tambah Balita');
        $('#ibuForm')[0].reset();
        $('#ibu_id').val('');
        $('#modalForm').removeClass('hidden');
    });

    // ✅ Close Modal
    $('#btnClose').click(function() {
        $('#modalForm').addClass('hidden');
    });

    // ✅ Save / Update Data
    $('#ibuForm').submit(function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        let id = $('#ibu_id').val();
        let url = id ? '/ibu/' + id : '/ibu';
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(res) {
                $('#modalForm').addClass('hidden');
                table.ajax.reload();
                alert('Data berhasil disimpan!');
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // ✅ Edit Data
    $(document).on('click', '.editBtn', function() {
        let id = $(this).data('id');
        $.get('/ibu/' + 'edit/'+ id, function(res) {
            $('#modalTitle').text('Edit Balita');
            $('#ibu_id').val(res.id);
            $('#nama_ibu').val(res.nama_ibu);
            $('#alamat').val(res.alamat);
            $('#no_telepon').val(res.no_telepon);
            $('#modalForm').removeClass('hidden');
        });
    });

    // ✅ Delete Data
    $(document).on('click', '.deleteBtn', function() {
        if(confirm('Yakin ingin hapus?')) {
            let id = $(this).data('id');
            $.ajax({
                url: '/ibu/' + id,
                method: 'DELETE',
                success: function(res) {
                    table.ajax.reload();
                    alert(res.message);
                }
            });
        }
    });
});
</script>
@endpush
