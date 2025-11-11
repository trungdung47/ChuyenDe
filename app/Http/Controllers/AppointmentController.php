<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // Hiển thị danh sách lịch khám của bệnh nhân
    public function index()
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with('doctor')
            ->get();

        $doctors = User::where('user_type', 'doctor')->get();

        return view('user.booking', compact('appointments', 'doctors'));
    }

    // Lưu lịch khám mới
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'time' => $request->time,
            'note' => $request->note,
            'status' => 'pending',
        ]);

        return redirect()->route('booking')->with('success', 'Đặt lịch khám thành công!');
    }
}
