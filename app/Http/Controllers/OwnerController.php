<?php

namespace App\Http\Controllers;

use App\Models\Appointments;
use App\Models\Orders;
use App\Models\Pets;
use App\Models\Reports;
use Illuminate\Http\Request;

class OwnerController extends Controller
{

    function Reports()
    {
         $reports = Reports::with(['appointment.owner', 'appointment.pet'])->get();
        return view('OwnerPanel.reports', ["reports" => $reports]);
    }

    function Appointments()
    {
        if (session()->has('ownerid')) {
            $id = session("ownerid");
            $appointments = Appointments::with(['pet', 'owner', 'vet'])
                ->whereHas('owner', function ($q) use ($id) {
                    $q->where('id', $id);   // condition on veterinarians
                })->get();
            return view('OwnerPanel.appointments', ["appointments" => $appointments]);
        } else {
            return redirect('/login')->with('reject', "Login First");
        }
    }

    function Orders()
    {
        if (session()->has('ownerid')) {
            $orders = Orders::with(['owner', 'items.product'])->get();
            return view('OwnerPanel.orders', ["orders" => $orders]);
        } else {
            return redirect('/login')->with('reject', "Login First");
        }
    }

    function Dashboard()
    {
        if (session()->has('ownerid')) {
            $data = Pets::where("owner_id", session("ownerid"))->get();
            $totalpets = Pets::where("owner_id", session("ownerid"))->count();
            $totalorders = Orders::where("ownerid", session("ownerid"))->count();
            $totalappointments = Appointments::where("ownerid", session("ownerid"))->count();
            return view('OwnerPanel.home', ["pets" => $data, "totalpets" => $totalpets, "totalorders" => $totalorders, "totalappointments" => $totalappointments]);
        } else {
            return redirect('/login')->with('reject', "Login First");
        }
    }
}
