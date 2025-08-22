<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Cviebrock\EloquentSluggable\Services\SlugService;

use function Laravel\Prompts\alert;

class CreateController extends Controller
{
    public function index()
    {
        return view('/info-kos', [
            'title' => 'Tambah data kosan',
            'active' => 'tambah data kosan',
            'kosts' => Kost::latest()->filter(request(['search', 'harga_min', 'harga_max', 'batasan_agama', 'batasan_mahasiswa', 'tipe_kos', 's_wifi', 's_lemari', 's_dapur', 's_lemari', 's_mejabelajar', 's_mesincuci', 's_kamar_mandi', 's_jemuran', 's_parkir', 's_listrik', 's_rooftop', 's_kipas', 's_ac']))->get(),
        ]);
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'nama_kos' => 'required|max:50|',
            'pemilik' => 'required|max:50|',
            'telp_pemilik' => ['required', 'numeric'],
            'lokasi' => 'required|max:150|',
            'panjang' => 'required|numeric',
            'lebar' => 'required|numeric',
            'kamar_kosong' => 'required|numeric',
            'harga_min' => 'required|numeric|min:100000',
            'harga_max' => 'required|numeric|max:10000000',
            'batasan_agama' => 'required|',
            'batasan_mahasiswa' => 'required|',
            'tipe_kos' => 'required',
            'tipe_bayar' => 'required',
            'watt_listrik' => '',
            's_listrik' => '',
            'pinpoint' => '',
            'deskripsi' => '',
            's_kamar_mandi' => 'required',
            's_wifi' => '',
            's_ac' => '',
            's_kipasangin' => '',
            's_kasur' => '',
            's_mejabelajar' => '',
            's_parkir' => '',
            's_dapur' => '',
            's_lemari' => '',
            's_kulkas' => '',
            's_jemuran' => '',
            's_rooftop' => '',
            's_mesincuci' => '',
            's_ventilasi' => '',

        ]);
        

        if ($request->file('foto')) {
            $validatedData['foto'] = $request->file('foto')->store('foto');
        }

        Kost::create($validatedData);

        alert('Data berhasil ditambahkan.');


        return redirect('/create');
    }

    public function destroy(Kost $kost)
    {
        Kost::destroy($kost->id);
        return redirect('/info-kos');
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Kost::class, 'slug', $request->nama_kos);
        return response()->json(['slug' => $slug]);
    }
}
