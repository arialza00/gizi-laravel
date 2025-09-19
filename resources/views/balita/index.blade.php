@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <h1 class="text-xl sm:text-2xl font-bold">Data Balita</h1>

        <!-- Add Button -->
        <button id="btnAdd" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
            Tambah Balita
        </button>
    </div>

    <!-- DataTable -->
    <div class="overflow-x-auto">
        <table id="balitaTable" class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700">
                    <th class="px-3 py-2 text-left">ID</th>
                    <th class="px-3 py-2 text-left">Nama Balita</th>
                    <th class="px-3 py-2 text-left">Tanggal Lahir</th>
                    <th class="px-3 py-2 text-left">Jenis Kelamin</th>
                    <th class="px-3 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="modalForm" 
     class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-2xl rounded-2xl bg-white dark:bg-gray-900 p-4 sm:p-6 shadow-xl">        <h2 class="text-xl font-semibold mb-4" id="modalTitle">Tambah Balita</h2>
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form id="balitaForm" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <input type="hidden" id="balita_id" name="id">
            <div class="mb-3">
                <label class="block mb-1">Nama Balita</label>
                <input type="text" name="nama_balita" id="nama_balita" class="w-full border rounded p-2">
            </div>
            <div class="mb-3">
                <label class="block mb-1">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" id="tgl_lahir" class="w-full border rounded p-2">
            </div>
            <div class="mb-3">
                <label class="block mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="w-full border rounded p-2">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block mb-1">ID Ibu</label>
                <select name="id_ibu" id="id_ibu" class="w-full border rounded p-2">
                    @foreach($ibu as $i)
                        <option value="{{ $i->id }}">{{ $i->nama_ibu }}</option>
                    @endforeach
                </select>

            </div>
            <div class="flex justify-end">
                <button type="button" id="btnClose" class="bg-gray-400 px-4 py-2 rounded mr-2">Tutup</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {
    // ✅ Setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // ✅ Initialize DataTable
    let table = $('#balitaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('balita.index') }}",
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
            { data: 'nama_balita', name: 'nama_balita' },
            { data: 'tgl_lahir', name: 'tgl_lahir' },
            { data: 'jenis_kelamin', name: 'jenis_kelamin', 
            render: function(data) {
                return data === 'L' ? 'Laki-laki' : 'Perempuan';
                } 
            },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        dom: '<"flex justify-between items-center p-2"lf>t<"flex justify-between items-center p-2"ip>' 
    });

    // ✅ Open Modal for Create
    $('#btnAdd').click(function() {
        $('#modalTitle').text('Tambah Balita');
        $('#balitaForm')[0].reset();
        $('#balita_id').val('');
        $('#modalForm').removeClass('hidden');
    });

    // ✅ Close Modal
    $('#btnClose').click(function() {
        $('#modalForm').addClass('hidden');
    });

    // ✅ Save / Update Data
    $('#balitaForm').submit(function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        let id = $('#balita_id').val();
        let url = id ? '/balita/' + id : '/balita';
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
        $.get('/balita/' + 'edit/'+ id, function(res) {
            $('#modalTitle').text('Edit Balita');
            $('#balita_id').val(res.id);
            $('#nama_balita').val(res.nama_balita);
            $('#tgl_lahir').val(res.tgl_lahir);
            $('#jenis_kelamin').val(res.jenis_kelamin);
            $('id_ibu').val(res.id_ibu);
            $('#modalForm').removeClass('hidden');
        });
    });

    // ✅ Delete Data
    $(document).on('click', '.deleteBtn', function() {
        if(confirm('Yakin ingin hapus?')) {
            let id = $(this).data('id');
            $.ajax({
                url: '/balita/' + id,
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

@endsection