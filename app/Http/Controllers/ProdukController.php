<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = DB::table('produk')
            ->leftJoin(
                'kategori',
                'produk.kategori_id',
                '=',
                'kategori.id'
            )
            ->select(
                'produk.*',
                'kategori.nama_kategori as kategori_nama'
            )
            ->orderByDesc('produk.created_at')
            ->get();

        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'nullable|exists:kategori,id',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:255',

             'gambar_produk' => 'nullable|array',
        'gambar_produk.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $kategoriNama = null;

        if (!empty($validated['kategori_id'])) {
            $kategoriNama = DB::table('kategori')
                ->where('id', $validated['kategori_id'])
                ->value('nama_kategori');
        }

        // Simpan data produk terlebih dahulu
    $produkId = DB::table('produk')->insertGetId([
        'nama_produk' => $validated['nama_produk'],
        'kategori_id' => $validated['kategori_id'] ?? null,
        'kategori' => $kategoriNama,
        'deskripsi' => $validated['deskripsi'] ?? null,
        'harga' => $validated['harga'],
        'stok' => $validated['stok'],
        'gambar' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

        // Simpan setiap gambar yang diunggah
        $gambarPertama = null;

        if ($request->hasFile('gambar_produk')) {
        foreach ($request->file('gambar_produk') as $gambar) {
            $path = $gambar->store('produk', 'public');

            // Catat gambar ke tabel gambar_produk
            DB::table('gambar_produk')->insert([
                'produk_id' => $produkId,
                'gambar' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Ambil gambar pertama untuk kompatibilitas halaman Home
            if ($gambarPertama === null) {
                $gambarPertama = $path;
            }
        }
    }

    // Simpan path gambar pertama pada tabel produk
    DB::table('produk')
        ->where('id', $produkId)
        ->update([
            'gambar' => $gambarPertama,
            'updated_at' => now(),
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $produk = DB::table('produk')
            ->leftJoin(
                'kategori',
                'produk.kategori_id',
                '=',
                'kategori.id'
            )
            ->select(
                'produk.*',
                'kategori.nama_kategori as kategori_nama'
            )
            ->where('produk.id', $id)
            ->first();

        abort_if(!$produk, 404);

        return view('admin.produk.show', compact('produk'));
    }

    public function edit(string $id)
    {
        $produk = DB::table('produk')
            ->where('id', $id)
            ->first();

        abort_if(!$produk, 404);

        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

public function update(Request $request, string $id)
{
    $produk = DB::table('produk')
        ->where('id', $id)
        ->first();

    abort_if(!$produk, 404);

    $validated = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'kategori_id' => 'nullable|exists:kategori,id',
        'deskripsi' => 'nullable|string',
        'harga' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:0',

        'gambar_produk' => 'nullable|array',
        'gambar_produk.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $kategoriNama = null;

    if (!empty($validated['kategori_id'])) {
        $kategoriNama = DB::table('kategori')
            ->where('id', $validated['kategori_id'])
            ->value('nama_kategori');
    }

    // Perbarui informasi produk
    DB::table('produk')
        ->where('id', $id)
        ->update([
            'nama_produk' => $validated['nama_produk'],
            'kategori_id' => $validated['kategori_id'] ?? null,
            'kategori' => $kategoriNama,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'updated_at' => now(),
        ]);

    // Tambahkan gambar baru tanpa menghapus gambar sebelumnya
    if ($request->hasFile('gambar_produk')) {
        foreach ($request->file('gambar_produk') as $gambar) {
            $path = $gambar->store('produk', 'public');

            DB::table('gambar_produk')->insert([
                'produk_id' => $id,
                'gambar' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Jika produk belum memiliki gambar utama, gunakan gambar baru
            if (empty($produk->gambar)) {
                DB::table('produk')
                    ->where('id', $id)
                    ->update([
                        'gambar' => $path,
                        'updated_at' => now(),
                    ]);

                $produk->gambar = $path;
            }
        }
    }

    return redirect()->route('produk.index')
        ->with('success', 'Produk berhasil diperbarui.');
}


    public function destroy(string $id)
{
    $produk = DB::table('produk')
        ->where('id', $id)
        ->first();

    abort_if(!$produk, 404);

    // Ambil semua gambar milik produk
    $gambarProduk = DB::table('gambar_produk')
        ->where('produk_id', $id)
        ->pluck('gambar')
        ->toArray();

    // Tambahkan gambar utama jika tersedia
    if (!empty($produk->gambar)) {
        $gambarProduk[] = $produk->gambar;
    }

    // Hapus file gambar dari storage
    if (!empty($gambarProduk)) {
        Storage::disk('public')->delete(
            array_unique($gambarProduk)
        );
    }

    // Hapus data produk
    // Data gambar_produk ikut terhapus karena cascade
    DB::table('produk')
        ->where('id', $id)
        ->delete();

    return redirect()->route('produk.index')
        ->with('success', 'Produk berhasil dihapus.');
    }
}
