<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CookingTip;

class CookingTipSeeder extends Seeder
{
    public function run(): void
{
    CookingTip::truncate();

    for ($i=1; $i<=50; $i++) {
        CookingTip::create([
            'judul' => "Cooking Tip #$i",
            'tips'  => "Ini adalah tips memasak ke-$i agar masakan lebih enak.",
            'gambar'=> null
        ]);
        
        $data = [
            // ===== DATA LAMA =====
            ['judul'=>'Nasi Goreng Lebih Harum','tips'=>'Gunakan api besar dan minyak panas','gambar'=>null],
            ['judul'=>'Ayam Goreng Renyah','tips'=>'Gunakan tepung maizena agar lebih crispy','gambar'=>null],
            ['judul'=>'Sambal Tidak Pahit','tips'=>'Goreng cabai sebentar saja','gambar'=>null],
            ['judul'=>'Sayur Tetap Hijau','tips'=>'Masukkan sayur terakhir','gambar'=>null],
            ['judul'=>'Telur Dadar Mengembang','tips'=>'Tambahkan sedikit air','gambar'=>null],

            ['judul'=>'Ikan Tidak Amis','tips'=>'Lumuri jeruk nipis sebelum dimasak','gambar'=>null],
            ['judul'=>'Daging Empuk','tips'=>'Rebus dengan nanas sebentar','gambar'=>null],
            ['judul'=>'Sup Lebih Gurih','tips'=>'Gunakan kaldu tulang','gambar'=>null],
            ['judul'=>'Tumis Tidak Lembek','tips'=>'Masak dengan api besar','gambar'=>null],
            ['judul'=>'Nasi Tidak Lengket','tips'=>'Gunakan nasi dingin','gambar'=>null],

            ['judul'=>'Gorengan Tidak Berminyak','tips'=>'Gunakan minyak panas','gambar'=>null],
            ['judul'=>'Soto Lebih Sedap','tips'=>'Masak lama dengan api kecil','gambar'=>null],
            ['judul'=>'Bakwan Renyah','tips'=>'Gunakan air es','gambar'=>null],
            ['judul'=>'Mie Tidak Lembek','tips'=>'Rebus sebentar saja','gambar'=>null],
            ['judul'=>'Rendang Tahan Lama','tips'=>'Masak sampai minyak keluar','gambar'=>null],

            ['judul'=>'Ayam Bakar Meresap','tips'=>'Diamkan bumbu semalaman','gambar'=>null],
            ['judul'=>'Perkedel Tidak Hancur','tips'=>'Gunakan kentang tua','gambar'=>null],
            ['judul'=>'Pepes Tidak Amis','tips'=>'Gunakan daun pisang segar','gambar'=>null],
            ['judul'=>'Oseng Pedas Mantap','tips'=>'Gunakan cabai rawit merah','gambar'=>null],
            ['judul'=>'Sup Bening','tips'=>'Buang busa saat merebus','gambar'=>null],

            ['judul'=>'Capcay Renyah','tips'=>'Masukkan sayur keras dulu','gambar'=>null],
            ['judul'=>'Ayam Ungkep Empuk','tips'=>'Masak dengan api kecil','gambar'=>null],
            ['judul'=>'Tempe Goreng Gurih','tips'=>'Rendam air garam','gambar'=>null],
            ['judul'=>'Tahu Tidak Hancur','tips'=>'Goreng minyak banyak','gambar'=>null],
            ['judul'=>'Sambal Awet','tips'=>'Tambahkan minyak panas','gambar'=>null],

            ['judul'=>'Ikan Bakar Tidak Lengket','tips'=>'Oles minyak sebelum bakar','gambar'=>null],
            ['judul'=>'Telur Rebus Mudah Kupas','tips'=>'Rendam air dingin','gambar'=>null],
            ['judul'=>'Nasi Uduk Wangi','tips'=>'Gunakan santan segar','gambar'=>null],
            ['judul'=>'Ayam Krispi Tahan Lama','tips'=>'Gunakan baking powder','gambar'=>null],
            ['judul'=>'Sup Tidak Keruh','tips'=>'Masukkan daging setelah air mendidih','gambar'=>null],

            ['judul'=>'Tumis Kangkung Hijau','tips'=>'Masak cepat','gambar'=>null],
            ['judul'=>'Ikan Goreng Garing','tips'=>'Lap ikan sampai kering','gambar'=>null],
            ['judul'=>'Sate Tidak Kering','tips'=>'Oles bumbu saat bakar','gambar'=>null],
            ['judul'=>'Sop Ayam Gurih','tips'=>'Gunakan tulang ayam','gambar'=>null],
            ['judul'=>'Makanan Tidak Hambar','tips'=>'Cicipi bertahap','gambar'=>null],

            ['judul'=>'Ayam Rica Pedas','tips'=>'Gunakan cabai segar','gambar'=>null],
            ['judul'=>'Bakso Kenyal','tips'=>'Gunakan es batu','gambar'=>null],
            ['judul'=>'Sayur Asem Segar','tips'=>'Gunakan asam jawa','gambar'=>null],
            ['judul'=>'Nasi Kuning Wangi','tips'=>'Gunakan daun pandan','gambar'=>null],
            ['judul'=>'Masakan Lebih Nikmat','tips'=>'Masak dengan sabar','gambar'=>null],

            // ===== DATA BARU (TAMBAHAN) =====
            ['judul'=>'Sambal Lebih Merah','tips'=>'Gunakan cabai merah segar','gambar'=>null],
            ['judul'=>'Gulai Tidak Pecah','tips'=>'Masukkan santan saat api kecil','gambar'=>null],
            ['judul'=>'Ayam Panggang Juicy','tips'=>'Oles mentega sebelum panggang','gambar'=>null],
            ['judul'=>'Nasi Goreng Restoran','tips'=>'Tambahkan mentega di akhir','gambar'=>null],
            ['judul'=>'Tumis Bawang Harum','tips'=>'Masukkan bawang saat minyak hangat','gambar'=>null],

            ['judul'=>'Sup Ayam Segar','tips'=>'Tambahkan jahe geprek','gambar'=>null],
            ['judul'=>'Ikan Kuah Bening','tips'=>'Gunakan air jeruk nipis','gambar'=>null],
            ['judul'=>'Sayur Tidak Pahit','tips'=>'Jangan masak terlalu lama','gambar'=>null],
            ['judul'=>'Ayam Goreng Gurih','tips'=>'Rendam bumbu minimal 30 menit','gambar'=>null],
            ['judul'=>'Perkedel Renyah','tips'=>'Goreng dua kali','gambar'=>null],
        ];

        CookingTip::insert($data);
    }
}
}