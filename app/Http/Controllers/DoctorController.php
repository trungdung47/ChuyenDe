<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorSchedule;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    // Hiển thị dashboard bác sĩ
    public function index()
    {
        $schedules = DoctorSchedule::where('doctor_id', Auth::id())->get();
        $appointments = Appointment::where('doctor_id', Auth::id())
            ->with('user')
            ->get();

        return view('doctor.dashboard', compact('schedules', 'appointments'));
    }

    // Thêm khung giờ khám
    public function storeSchedule(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
        ]);

        DoctorSchedule::create([
            'doctor_id' => Auth::id(),
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'available',
        ]);

        return redirect()->back()->with('success', 'Đã thêm lịch khám thành công!');
    }

    // Xác nhận hoặc hủy lịch bệnh nhân
    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required']);
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }
}
