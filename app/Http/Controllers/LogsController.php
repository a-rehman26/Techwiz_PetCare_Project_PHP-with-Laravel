<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Logs;
use Illuminate\Http\Request;

class LogsController extends Controller
{
    function showLogs()
    {
        if (session()->has("shelterid")) {
            $shelterid = session("shelterid");
            $pets = Adoption::where("shelterid", $shelterid)->get();
            return view("Shelter.addlogs", ["pets" => $pets]);
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function Logs()
    {
        if (session()->has("shelterid")) {
            $shelterid = session("shelterid");
            $pets = Logs::with('adoption.pet')
                ->whereHas('adoption', function ($q) use ($shelterid) {
                    $q->where('shelterid', $shelterid);
                })
                ->get();
            return view("Shelter.logs", ["pets" => $pets]);
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function AddLogs(Request $request)
    {
        if (session()->has("shelterid")) {
            $valid = $request->validate([
                "petid" => "required|integer",
                "activity_type" => "required|min:3",
                "details" => "required|min:3",
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required',
                "staff_name" => "required|min:3"
            ]);
            $log = new Logs();
            $log->shelterid = session("shelterid");
            $log->petid = $valid['petid'];
            $log->activity_type = $valid['activity_type'];
            $log->details = $valid['details'];
            $log->date = $valid['date'];
            $log->time = $valid['time'];
            $log->staff_name = $valid['staff_name'];
            $log->save();
            return redirect("/shelter/logs")->with("success", "Log Added");
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function DeleteLogs($id)
    {
        if (session()->has("shelterid")) {
            $pets = Logs::destroy($id);
            return redirect()->back()->with("success", "Delete Successfully");
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function FindLogs($id)
    {
        if (session()->has("shelterid")) {
            $pets = Logs::find($id);
            return view("Shelter.editlogs", ["pets" => $pets]);

        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function EditLogs(Request $request,$id)
    {
        if (session()->has("shelterid")) {
            $valid = $request->validate([
                "activity_type" => "required|min:3",
                "details" => "required|min:3",
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required',
                "staff_name" => "required|min:3"
            ]);
            $log = Logs::find($id);
            $log->activity_type = $valid['activity_type'];
            $log->details = $valid['details'];
            $log->date = $valid['date'];
            $log->time = $valid['time'];
            $log->staff_name = $valid['staff_name'];
            $log->save();
            return redirect("/shelter/logs")->with("success", "Log Updated");
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

}
