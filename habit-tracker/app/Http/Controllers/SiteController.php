<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    //
    public function index()
    {
        $name = 'Isaac';
        $habits = ['Jogar Brawl Stars', 'Encher o saco', 'Furtar', 'Orar', 'Rir', 'Dormir', 'Ah naoo'];
        return view('home', [
            'name' => $name,
            'habits' => $habits
        ]);
    }

    public function dashboard(){
        return view('dashboard');
    }
}
