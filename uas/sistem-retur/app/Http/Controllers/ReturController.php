<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Retur;

class ReturController extends Controller
{
    public function dashboard()
    {
        $totalRetur = Retur::count();

        $belumDipotong = Retur::where('status', 'Belum Dipotong')->count();

        $sudahDipotong = Retur::where('status', 'Sudah Dipotong')->count();

        $returTerbaru = Retur::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRetur',
            'belumDipotong',
            'sudahDipotong',
            'returTerbaru'
        ));
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $returs = Retur::when($search, function ($query) use ($search) {

            $query->where('nomor_retur', 'like', "%{$search}%")
                ->orWhere('nama_sales', 'like', "%{$search}%")
                ->orWhere('nama_toko', 'like', "%{$search}%");

        })
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();

        return view('admin.retur', compact('returs', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_retur'     => 'required|numeric|digits_between:4,7|unique:returs,nomor_retur',
            'nama_sales'      => 'required',
            'nama_toko'       => 'required',
            'alamat_toko'     => 'required',
            'total_retur'     => 'required',
            'foto_nota'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_retur'   => 'required|date',
            'tanggal_terima'  => 'required|date|after_or_equal:tanggal_retur',
        ]);

        $foto = $request->file('foto_nota')->store('nota', 'public');

        Retur::create([
            'nomor_retur'    => $request->nomor_retur,
            'nama_sales'     => $request->nama_sales,
            'nama_toko'      => $request->nama_toko,
            'alamat_toko'    => $request->alamat_toko,
            'total_retur'    => preg_replace('/[^0-9]/', '', $request->total_retur),
            'foto_nota'      => $foto,
            'tanggal_retur'  => $request->tanggal_retur,
            'tanggal_terima' => $request->tanggal_terima,
            'status'         => 'Belum Dipotong',
        ]);

        return redirect()
            ->route('admin.retur')
            ->with('success', 'Data retur berhasil ditambahkan.');
    }

    public function search(Request $request)
    {
        $search = $request->search;

        $returs = Retur::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_retur', 'like', "%{$search}%")
                ->orWhere('nama_sales', 'like', "%{$search}%")
                ->orWhere('nama_toko', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('admin.partials.retur-table', compact('returs'));
    }

    public function edit($id)
    {
        $retur = Retur::find($id);

        if (!$retur) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ],404);
        }


        return response()->json($retur);
    }

    public function update(Request $request, $id)
    {
        $retur = Retur::find($id);


        if(!$retur){
            return redirect()
                ->route('admin.retur')
                ->with('error','Data tidak ditemukan');
        }


        $request->validate([
            'nomor_retur'=>'required',
            'nama_sales'=>'required',
            'nama_toko'=>'required',
            'alamat_toko'=>'required',
            'total_retur'=>'required',
            'tanggal_retur'=>'required',
            'tanggal_terima'=>'required',
        ]);


        $data = [
            'nomor_retur'=>$request->nomor_retur,
            'nama_sales'=>$request->nama_sales,
            'nama_toko'=>$request->nama_toko,
            'alamat_toko'=>$request->alamat_toko,
            'total_retur'=>preg_replace('/[^0-9]/','',$request->total_retur),
            'tanggal_retur'=>$request->tanggal_retur,
            'tanggal_terima'=>$request->tanggal_terima,
        ];


        if($request->hasFile('foto_nota')){

            $data['foto_nota'] =
                $request->file('foto_nota')
                ->store('nota','public');

        }


        $retur->update($data);


        return redirect()
            ->route('admin.retur')
            ->with('success','Data retur berhasil diperbarui');
    }

    public function selesai($id)
    {
        $retur = Retur::find($id);

        if (!$retur) {
            return redirect()
                ->route('admin.retur')
                ->with('error', 'Data tidak ditemukan');
        }

        $retur->update([
            'status' => 'Sudah Dipotong'
        ]);

        return redirect()
            ->route('admin.retur')
            ->with('success', 'Status retur berhasil diperbarui.');
    }

    public function dashboardSales()
    {
        $totalRetur = Retur::count();

        $belumDipotong = Retur::where('status', 'Belum Dipotong')->count();

        $sudahDipotong = Retur::where('status', 'Sudah Dipotong')->count();

        $returTerbaru = Retur::latest()->take(5)->get();

        return view('sales.dashboard', compact(
            'totalRetur',
            'belumDipotong',
            'sudahDipotong',
            'returTerbaru'
        ));
    }

    public function indexSales(Request $request)
    {
        $search = $request->search;

        $returs = Retur::when($search, function ($query) use ($search) {

            $query->where('nomor_retur', 'like', "%{$search}%")
                ->orWhere('nama_sales', 'like', "%{$search}%")
                ->orWhere('nama_toko', 'like', "%{$search}%");

        })
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();

        return view('sales.retur', compact('returs', 'search'));
    }

    public function salesRetur(Request $request)
    {
        $search = $request->search;

        $returs = Retur::when($search, function ($query) use ($search) {

            $query->where('nomor_retur', 'like', "%{$search}%")
                ->orWhere('nama_sales', 'like', "%{$search}%")
                ->orWhere('nama_toko', 'like', "%{$search}%");

        })
        ->orderBy('created_at','desc')
        ->paginate(10)
        ->withQueryString();

        return view('sales.retur', compact('returs','search'));
    }

    public function salesSearch(Request $request)
    {
        $search = $request->search;

        $returs = Retur::when($search, function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('nomor_retur','like',"%{$search}%")
                ->orWhere('nama_sales','like',"%{$search}%")
                ->orWhere('nama_toko','like',"%{$search}%");

            });

        })
        ->orderBy('created_at','desc')
        ->paginate(10);

        return view('sales.partials.retur-table', compact('returs'));
    }
}