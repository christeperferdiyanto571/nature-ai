<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AIController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function predict(Request $request)
    {
        // 1. Validasi gambar
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Simpan gambar sementara ke folder public/images (menghindari error symlink di Windows)
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);
        
        $fullPath = public_path('images/' . $filename);
        $relativePath = '/images/' . $filename;

        // 3. Panggil Python (Gunakan 'python' atau 'py' sesuai laptopmu)
        // Kita kirim path gambar ke file predict.py
        $command = "py " . base_path('predict.py') . " " . escapeshellarg($fullPath) . " 2>&1";
        $output = shell_exec($command);

// ... (kode di atasnya tetap sama)

        // 4. Ambil hasil JSON dari Python
        // Karena TensorFlow sering mencetak Warning ke layar, kita ekstrak saja format JSON-nya
        preg_match('/\{.*\}/s', $output, $matches);
        $jsonOutput = $matches[0] ?? null;
        
        $result = json_decode($jsonOutput, true);

        // Jika python gagal mengembalikan JSON, kita tangkap outputnya
        if ($result === null) {
            $result = [
                'status' => 'error',
                'message' => 'Python Error: ' . ($output ? $output : 'Tidak ada output dari python.')
            ];
        }

        // KODE BARU: Gunakan redirect 'back' dengan 'with' (Session)
        return back()->with([
            'prediction' => $result,
            'imageUrl' => $relativePath
        ]);
    }
}