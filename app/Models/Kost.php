<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'nama_kos',
        'pemilik',
        'telp_pemilik',
        'kamar_kosong',
        'lokasi',
        'pinpoint',
        'harga_min',
        'harga_max',
        'tipe_bayar',
        'batasan_agama',
        'tipe_kos',
        'batasan_mahasiswa',
        'panjang',
        'lebar',
        'watt_listrik',
        's_listrik',
        's_kamar_mandi',
        's_ac',
        's_kipasangin',
        's_kasur',
        's_mejabelajar',
        's_wifi',
        's_parkir',
        's_dapur',
        's_lemari',
        's_kulkas',
        's_jemuran',
        's_rooftop', // Corrected typo here
        's_mesincuci',
        's_ventilasi',
        'deskripsi',
        'foto',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama_kos'
            ]
        ];
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('nama_kos', 'like', '%' . $search . '%');
        });

        $query->when($filters['harga_min'] ?? false, function ($query, $harga_min) {
            return $query->where('harga_min', '>', $harga_min);
        });

        $query->when($filters['harga_max'] ?? false, function ($query, $harga_max) {
            return $query->where('harga_max', '<', $harga_max);
        });

        $query->when($filters['batasan_agama'] ?? false, function ($query, $batasan_agama) {
            return $query->where('batasan_agama', $batasan_agama);
        });

        $query->when($filters['tipe_kos'] ?? false, function ($query, $tipe_kos) {
            return $query->where('tipe_kos', $tipe_kos);
        });

        $query->when($filters['batasan_mahasiswa'] ?? false, function ($query, $batasan_mahasiswa) {
            return $query->where('batasan_mahasiswa', $batasan_mahasiswa);
        });

        $query->when($filters['s_ac'] ?? false, function ($query, $s_ac) {
            return $query->where('s_ac', $s_ac);
        });

        $query->when($filters['s_wifi'] ?? false, function ($query, $s_wifi) {
            return $query->where('s_wifi', $s_wifi);
        });

        $query->when($filters['s_kamar_mandi'] ?? false, function ($query, $s_kamar_mandi) {
            return $query->where('s_kamar_mandi', $s_kamar_mandi);
        });

        $query->when($filters['s_mejabelajar'] ?? false, function ($query, $s_mejabelajar) {
            return $query->where('s_mejabelajar', $s_mejabelajar);
        });

        $query->when($filters['s_mesincuci'] ?? false, function ($query, $s_mesincuci) {
            return $query->where('s_mesincuci', $s_mesincuci);
        });

        $query->when($filters['s_listrik'] ?? false, function ($query, $s_listrik) {
            return $query->where('s_listrik', $s_listrik);
        });

        $query->when($filters['s_rooftop'] ?? false, function ($query, $s_rooftop) {
            return $query->where('s_rooftop', $s_rooftop);
        });

        $query->when($filters['s_jemuran'] ?? false, function ($query, $s_jemuran) {
            return $query->where('s_jemuran', $s_jemuran);
        });

        $query->when($filters['s_parkir'] ?? false, function ($query, $s_parkir) {
            return $query->where('s_parkir', $s_parkir);
        });

        $query->when($filters['s_kipasangin'] ?? false, function ($query, $s_kipasangin) {
            return $query->where('s_kipasangin', $s_kipasangin);
        });

        $query->when($filters['s_lemari'] ?? false, function ($query, $s_lemari) {
            return $query->where('s_lemari', $s_lemari);
        });

        $query->when($filters['s_kasur'] ?? false, function ($query, $s_kasur) {
            return $query->where('s_kasur', $s_kasur);
        });

        $query->when($filters['s_dapur'] ?? false, function ($query, $s_dapur) {
            return $query->where('s_dapur', $s_dapur);
        });
    }
}
