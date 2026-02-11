<?php 
 
namespace Database\Seeders; 
 
use Illuminate\Database\Seeder; 
use App\Models\Barang; 
 
 
class BarangSeeder extends Seeder 
{ 
    /** 
     * Run the database seeds. 
     */ 
    public function run(): void 
    { 
        // 
        Barang::create([ 
            'nama_barang' => 'Buku', 
            'harga_barang' => 3000, 
        ]); 
    } 
} 