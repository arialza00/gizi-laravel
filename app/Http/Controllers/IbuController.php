<?php

namespace App\Http\Controllers;

use App\Models\Ibu;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class IbuController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Ibu::get(['id', 'nama_ibu']);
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
        return view('ibu.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ibu' => 'required|string',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
        ]);

        return Ibu::updateOrCreate(
            ['id' => $request->id],
            [$request->all()]
        );
    }

    public function edit($id)
    {
        return Ibu::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $ibu = Ibu::findOrFail($id);
        $ibu->update($request->all());
        return $ibu;
    }

    public function destroy($id)
    {
        Ibu::destroy($id);
        return response()->noContent();
    }
}
