<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class UserController extends Controller
{
     public function Dashboard()
    {
        if (Auth::check() && Auth::user()->user_type == 'user') {
            return view('user.index');
        } 
        else if (Auth::check() && Auth::user()->user_type == 'admin') {
            return view('admin.dashboard');
        } 
        else if (Auth::check() && Auth::user()->user_type == 'doctor') {
             $appointments = Appointment::where('doctor_id', Auth::id())->get();
            return view('doctor.dashboard');
        } 
        else {
            return redirect('/'); 
        }
    }

    public function Index()
    {
        if (Auth::check()) {

            return redirect()->route('dashboard');
        }

        return view('maindesign');
    }
}
