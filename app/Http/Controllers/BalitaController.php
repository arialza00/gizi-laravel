<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use Illuminate\Http\Request;
use App\Models\Ibu;
use Yajra\DataTables\Facades\DataTables;

class BalitaController extends Controller
{
    public function index(Request $request)
    {
        $ibu = Ibu::get(['id', 'nama_ibu']);
        if ($request->ajax()) {
            $data = Balita::get(['id', 'nama_balita', 'tgl_lahir', 'jenis_kelamin']);
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<button data-id="'.$row->id.'" class="editBtn bg-yellow-500 text-white px-2 py-1 rounded">Edit</button> ';
                $btn .= '<button data-id="'.$row->id.'" class="deleteBtn bg-red-500 text-white px-2 py-1 rounded">Delete</button>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        return view('balita.index', compact('ibu'));
    }

    public function create()
    {
        $balita = Balita::all();
        $ibu = Ibu::all();
        return view('balita.create', compact('balita','ibu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_balita' => 'required|string',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'id_ibu' => 'required|exists:ibus,id'
        ]);

        Balita::updateOrCreate(
            ['id' => $request->id],
            ['nama_balita' => $request->nama_balita,
            'tgl_lahir' => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'id_ibu' => $request->id_ibu,
        ]);

        return redirect()->route('balita.index')->with('success', 'Balita created successfully.');
    }

    public function edit($id)
    {
        return Balita::with('ibu')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $balita = Balita::findOrFail($id);
        $balita->update($request->all());
        return $balita;
    }

    public function destroy($id)
    {
        Balita::destroy($id);
        return response()->noContent();
    }
}
