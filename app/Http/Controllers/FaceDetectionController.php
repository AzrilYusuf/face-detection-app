<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Import facade/kelas paket face detection
use Arhey\FaceDetection\Facades\FaceDetection;
use Intervention\Image\ImageManager;

class FaceDetectionController extends Controller
{
    public function showForm()
    {
        return view('face_detect.form');
    }

    public function detect(Request $request)
    {
        // validasi input
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png'
        ]);

        // simpan sementara gambar yang diupload
        $imagePath = $request->file('image')->store('uploads', 'public');

        // path lengkap
        $fullPath = storage_path('app/public/' . $imagePath);

        // jalankan deteksi wajah
        // $manager = new ImageManager(['driver' => 'imagick']); // or 'imagick'
        $face = FaceDetection::extract($fullPath);

        // cek apakah wajah ditemukan
        $found = $face->found; // boolean, tergantung paket

        // bounding box jika ada
        $bounds = $found ? $face->bounds : null;

        // Anda juga bisa menyimpan crop wajah
        if ($found) {
            $croppedFilename = 'cropped_' . basename($imagePath);
            $face->save(storage_path('app/public/uploads/' . $croppedFilename));
        } else {
            $croppedFilename = null;
        }

        return view('face_detect.result', compact('found', 'bounds', 'imagePath', 'croppedFilename'));
    }
}