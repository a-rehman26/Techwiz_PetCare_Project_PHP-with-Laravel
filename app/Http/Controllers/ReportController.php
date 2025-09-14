<?php

namespace App\Http\Controllers;

use App\Models\Appointments;
use App\Models\Reports;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    function ReportGenerate(Request $request){
        $valid = $request->validate([
            "symptoms" => "required|min:3",
            "past_treatments" => "required|min:3",
            "lab_results" => "required|min:3",
            "prescriptions" => "required|min:3",
            "diagnosis" => "required|min:3",
            "follow_up" => "required|min:3"
        ]);
        $id = $request->id;
        $vetid = session("veterinatorid");
        $report = new Reports();
        $report->appointmentid = $id;
        $report->vetid = $vetid;
        $report->symptoms = $valid['symptoms'];
        $report->past_treatments = $valid['past_treatments'];
        $report->lab_results = $valid['lab_results'];
        $report->prescriptions = $valid['prescriptions'];
        $report->diagnosis = $valid['diagnosis'];
        $report->follow_up = $valid['follow_up'];
        $report->save();
        $appt = Appointments::find($id);
        $appt->status = "completed";
        $appt->save();
        return redirect('/veterinator/confirmed')->with("success","Report Generated");
    }
}
