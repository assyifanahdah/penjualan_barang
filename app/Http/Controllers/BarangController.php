<?php  
  
namespace App\Http\Controllers;  
  
 
use App\Models\Barang;  
use Illuminate\Http\Request;  
  
class BarangController extends Controller  
{  
    //  
    public function index()  
    {  
        $barangs = Barang::simplePaginate(10);  
        return view('barang.index', compact('barangs'));  
    }  
 
    public function create()  
    {  
        return view('barang.create');  
    }  
 
    public function store(Request $request)  
    {  
        $request->validate([  
            'nama_barang' => 'required|string|max:255',  
            'harga_barang' => 'required|numeric',  
        ]);  
 
        Barang::create([  
            'nama_barang' => $request->nama_barang,  
            'harga_barang' => $request->harga_barang,  
        ]);  
 
        return redirect()->route('barang.index') 
        ->with('success', 'Barang Berhasil Ditambahkan'); 
    }  
 
    public function edit($id)  
    {  
        $barang = Barang::findOrFail($id);  
        return view('barang.edit', compact('barang'));  
    }  
 
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang,
        ]);

        return redirect()->route('barang.index')
        ->with('success', 'Barang berhasil di update');
    }

    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->route('barang.index')
        ->with('success', 'Barang berhasil dihapus');
    }
}