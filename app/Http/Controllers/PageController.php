<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login(){
        return view('login');
    }
    public function submit(Request $request){
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === 'namira' && $password === 'namiragns'){
            return redirect()->route('dashboard', ['username' => $username]);
        }
        return back()->with('error', 'Username atau password salah!');
    }
    public function dashboard(Request $request){
        $username = $request->query('username');
        return view('dashboard', ['username' => $username]);
    }
    public function pengelolaan(){
        $dataMobil = [
            ['gambar' => 'civic.jpg', 'plat' => 'DK 1234 FB', 'model' => 'Civic', 'status' =>'Sudah DP', 'total biaya' => 10000000, 'dp' => 2000000],
            ['gambar' => 'avanza.png', 'plat' => 'DK 5678 GH', 'model' => 'Avanza', 'status' =>'Belum DP', 'total biaya' => 3000000, 'dp' => 0],
            ['gambar' => 'terios.jpg', 'plat' => 'DK 9101 IJ', 'model' => 'Terios', 'status' =>'Lunas', 'total biaya' => 4000000, 'dp' => 4000000],
            ['gambar' => 'innova.jpg', 'plat' => 'DK 1121 KL', 'model' => 'Innova', 'status' =>'Sudah DP', 'total biaya' => 6000000, 'dp' => 1500000],
        ];

        foreach ($dataMobil as &$mobil) {
            if ($mobil['status'] == 'Lunas') {
                $mobil['sisa pembayaran'] = 0;
            } else {
                $mobil['sisa pembayaran'] = $mobil['total biaya'] - $mobil['dp'];
            }
        }
        return view('pengelolaan', ['dataMobil'=> $dataMobil]);
    }
    public function profile(Request $request){
        $username = $request->query('username');
        return view('profile', ['username' => $username]);
    }
    public function logout(){
        return redirect()->route('login');
    }
}
