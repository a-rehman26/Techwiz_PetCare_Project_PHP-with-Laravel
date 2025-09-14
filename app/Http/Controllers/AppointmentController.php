<?php

namespace App\Http\Controllers;

use App\Models\Appointments;
use App\Models\Pets;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    function pendingAppointment()
    {
        if (session()->has("veterinatorid")) {
            $vetid = session('veterinatorid');
            $data = Appointments::where('status', 'pending')
                ->where('vetid', $vetid)
                ->get();
            return view('Veterinator.pending', ['appointments' => $data]);
        } else {
            return redirect("/login");
        }
    }

    function confirmedAppointment()
    {
        if (session()->has("veterinatorid")) {
            $vetid = session('veterinatorid');
            $data = Appointments::where('status', 'confirmed')
                ->where('vetid', $vetid)
                ->get();
            return view('Veterinator.confirmed', ['appointments' => $data]);
        } else {
            return redirect("/login");
        }
    }

    function completedAppointment()
    {
        if (session()->has("veterinatorid")) {
            $vetid = session('veterinatorid');
            $data = Appointments::where('status', 'completed')
                ->where('vetid', $vetid)
                ->get();
            return view('Veterinator.completed', ['appointments' => $data]);
        } else {
            return redirect("/login");
        }
    }

    function cancelledAppointment()
    {
        if (session()->has("veterinatorid")) {
            $vetid = session('veterinatorid');
            $data = Appointments::where('status', 'cancelled')
                ->where('vetid', $vetid)
                ->get();
            return view('Veterinator.cancelled', ['appointments' => $data]);
        } else {
            return redirect("/login");
        }
    }

    function ChangeStatus(Request $request, $id)
    {
        $appt = Appointments::find($id);
        $appt->status = $request->status;
        $appt->save();
        return redirect()->back();
    }

    function MakeAppointment(Request $request)
    {
        $valid = $request->validate([
            "petid" => "required",
            "vetid" => "required",
            "appointment_time" => "required"
        ]);

        $appointment = new Appointments();
        $appointment->petid = $valid['petid'];
        $appointment->vetid = $valid['vetid'];
        $appointment->ownerid = session("ownerid");
        $appointment->appointment_time = $valid['appointment_time'];
        $appointment->save();
        return redirect("/")->with("success", "Appointment Created");
    }

    function ViewAppointments()
    {
        if (session()->has("veterinatorid")) {
            $vetid = session("veterinatorid");
            $appointments = Appointments::with(['pet', 'owner', 'vet'])
                ->whereHas('vet', function ($q) use ($vetid) {
                    $q->where('id', $vetid);   // condition on veterinarians
                })->get();
            return view("Veterinator.appointments", ["appointments" => $appointments]);
        } else {
            return redirect("/login");
        }
    }

    function Appointment()
    {
        if (session()->has("ownerid")) {
            $vets = User::where("role", "Veterinator")->get();
            $pets = Pets::where("owner_id", session("ownerid"))->get();
            return view("appointments", ['vets' => $vets, 'pets' => $pets]);
        } else {
            return redirect("/login")->with("reject", "Please Login First");
        }
    }
}
