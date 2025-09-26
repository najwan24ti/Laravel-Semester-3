<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         // Data pegawai
        $employee_name = 'Ahmad Najwan Danendra';
        $birth_date = Carbon::createFromDate(2000, 5, 15); // Tanggal lahir
        $position = 'Software Engineer';
        $skills = ['PHP', 'Laravel', 'JavaScript', 'HTML', 'CSS']; // Minimal 5
        $join_date = Carbon::createFromDate(2021, 1, 1); // Tanggal mulai kerja
        $salary = 10000000000000; // Gaji bulanan
        $career_goal = 'Menjadi CEO Perusahaan teknologi sawit terbesar ';

        // Hitung usia
        $age = $birth_date->age;

        // Hitung lama bekerja (dalam hari)
        $working_duration = $join_date->diffInDays(Carbon::now());

        // Pesan berdasarkan durasi kerja
        $work_message = $working_duration < 730
            ? 'Masih pegawai baru, tingkatkan pengalaman kerja!'
            : 'Sudah senior, jadilah teladan bagi rekan kerja!';

        // Kirim data ke view
        return view('halaman-pegawai-profil', [
            'employee_name' => $employee_name,
            'age' => $age,
            'position' => $position,
            'skills' => $skills,
            'join_date' => $join_date->toDateString(),
            'working_duration' => $working_duration,
            'salary' => $salary,
            'career_goal' => $career_goal,
            'work_message' => $work_message
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

}
