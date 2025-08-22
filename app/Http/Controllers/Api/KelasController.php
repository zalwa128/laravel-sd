<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas; 

class KelasController extends Controller
{
    // GET /api/kelas
    public function index(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        // Query daftar kelas
        $query = Kelas::query();

        if ($search) {
            $query->where('nama_kelas', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        $kelas = $query->paginate($perPage);

        return response()->json([
            'data' => $kelas->items()
        ], 200);
    }

    
    public function show($id)
    {
        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Kelas tidak ditemukan'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $kelas->id,
                'nama_kelas' => $kelas->nama_kelas,
                'deskripsi' => $kelas->deskripsi,
                'user_id' => $kelas->user_id
            ]
        ], 200);
    }

    // POST /api/kelas
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|max:100',
            'deskripsi'  => 'nullable|max:255',
            'user_id'    => 'required|exists:users,id'
        ]);

        $kelas = Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'deskripsi'  => $request->deskripsi,
            'user_id'    => $request->user_id
        ]);

        return response()->json([
            'message' => 'Kelas berhasil ditambahkan',
            'data'    => $kelas
        ], 201); 
    }

    // PUT /api/kelas/{id}
    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Kelas tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_kelas' => 'required|max:100',
            'deskripsi'  => 'nullable|max:255',
            'user_id'    => 'nullable|exists:users,id'
        ]);

        $kelas->update($request->only(['nama_kelas','deskripsi','user_id']));

        return response()->json([
            'message' => 'Kelas berhasil diupdate',
            'data'    => $kelas
        ], 200);
    }

    // DELETE /api/kelas/{id}
    public function destroy($id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Kelas tidak ditemukan'], 404);
        }

        $kelas->delete();

        return response()->json(['message' => 'Kelas berhasil dihapus'], 200);
    }
}
