<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Balita;
use App\Models\Kader;   
use Illuminate\Http\Request;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $balita = Balita::all();
        $kader = Kader::all();
        $today = Carbon::today()->format('Y-m-d');
        if ($request->ajax()) {
            $data = Kunjungan::with(['balita', 'kader'])->get();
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
        return view('kunjungan.index', compact('balita', 'kader', 'today'));
    }

    public function create()
    {
        $balita = Balita::all();
        $kader = Kader::all();
        $today = Carbon::today()->format('Y-m-d');;
        return view('kunjungan.create', compact('balita','kader', 'today'));
    }


    public function calculateStatus($berat, $tinggi)
    {
        $bmi = round($berat / (($tinggi / 100) ** 2), 2);
        if ($bmi < 18.5) {
            return 'Kurus';
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            return 'Normal';
        } elseif ($bmi >= 25 && $bmi < 30) {
            return 'Gemuk';
        } else {
            return 'Obesitas';
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_kunjungan' => 'required|date',
            'id_balita' => 'required|exists:balitas,id',
            'id_kader' => 'required|exists:kaders,id',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric'
        ]);
        $bmi = round($request->berat_badan / (($request->tinggi_badan / 100) ** 2), 2);
        $status_gizi = $this->calculateStatus($request->berat_badan, $request->tinggi_badan);
        Kunjungan::updateOrCreate(
            ['id' => $request->id],
            [
                'tgl_kunjungan' => Carbon::parse($request->tgl_kunjungan)->format('Y-m-d'),
                'id_balita'     => $request->id_balita,
                'id_kader'      => $request->id_kader,
                'berat_badan'   => $request->berat_badan,
                'tinggi_badan'  => $request->tinggi_badan,
                'bmi'           => $bmi,
                'status_gizi'   => $status_gizi,
            ]
        );

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan created successfully.');
    }

    public function show($id)
    {
        return Kunjungan::with(['balita', 'kader'])->findOrFail($id);
    }

    public function edit($id)
    {
        $kunjungan = Kunjungan::with(['balita', 'kader'])->findOrFail($id);
        $balita = Balita::all();
        $kader = Kader::all();
        $today = Carbon::today()->format('Y-m-d');;
        return view('kunjungan.edit', compact('kunjungan', 'balita', 'kader', 'today'));
    }

    public function update(Request $request, $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->update($request->all());
        return $kunjungan;
    }

    public function destroy($id)
    {
        Kunjungan::destroy($id);
        return response()->noContent();
    }
}
