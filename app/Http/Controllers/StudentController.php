<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentController extends Controller
{
    // Menampilkan halaman form
    public function index()
    {
        return view('student.form');
    }

    // Menyimpan data ke session
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20'
        ], [
            'nama.required' => 'Nama wajib diisi!',
            'nim.required' => 'NIM wajib diisi!'
        ]);

        // Simpan ke session (BUKAN database/SARA)
        Session::put('student_nama', $request->nama);
        Session::put('student_nim', $request->nim);

        // Redirect ke halaman display
        return redirect()->route('student.display')->with('success', 'Data berhasil disimpan ke session!');
    }

    // Menampilkan data dari session
    public function display()
    {
        // Cek apakah data ada di session
        if (!Session::has('student_nama') || !Session::has('student_nim')) {
            return redirect()->route('student.form')->with('error', 'Tidak ada data di session. Silakan isi form terlebih dahulu.');
        }

        // Ambil data dari session
        $nama = Session::get('student_nama');
        $nim = Session::get('student_nim');

        return view('student.display', compact('nama', 'nim'));
    }

    // Menghapus session
    public function clear()
    {
        Session::forget(['student_nama', 'student_nim']);
        return redirect()->route('student.form')->with('success', 'Session berhasil dihapus!');
    }
}