<?php

namespace App\Http\Controllers;

use App\Models\Kader;
use Illuminate\Http\Request;

class KaderController extends Controller
{
    public function index()
    {
        return Kader::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kader' => 'required|string',
            'no_hp' => 'required|string',
        ]);

        return Kader::updateOrCreate(
            ['id' => $request->id],
            [$request->all()]);
    }

    public function show($id)
    {
        return Kader::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $kader = Kader::findOrFail($id);
        $kader->update($request->all());
        return $kader;
    }

    public function destroy($id)
    {
        Kader::destroy($id);
        return response()->noContent();
    }
}
