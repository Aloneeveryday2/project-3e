<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }

    public function coordinateurDashboard(){
        return view('coordinateurs.dashboard');
    }

    public function professeurDashboard(){
        return view('professeurs.dashboard');
    }

    public function eleveDashboard(){
        return view('eleves.dashboard');
    }
}
