<?php 
 
namespace Database\Seeders; 
 
use Illuminate\Database\Seeder; 
use App\Models\Pelanggan; 
use Illuminate\Support\Facades\Hash; 
 
class PelangganSeeder extends Seeder 
{ 
    /** 
     * Run the database seeds. 
     */ 
    public function run(): void 
    { 
        Pelanggan::create([ 
            'nama_pelanggan' => 'Andi', 
            'alamat' => 'Bandung', 
        ]); 
    } 
} 