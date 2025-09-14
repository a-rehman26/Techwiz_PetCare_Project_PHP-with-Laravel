<?php

namespace App\Http\Controllers;

use App\Models\Adopters;
use App\Models\Adoption;
use App\Models\Logs;
use App\Models\Shelters;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class ShelterController extends Controller
{
    function EditProfile(Request $request, $id)
    {
        $valid = $request->validate([
            "name" => "required|alpha|min:3|max:15",
            "email" => "required|email",
            "contact" => "required",
            "address" => "required",
            "contact_person" => "required|min:3",
            "phone" => "required|min:3",
        ]);

        $vet = Shelters::updateOrCreate(["shelter_id" => $id], [
            "contact_person" => $valid["contact_person"],
            "phone" => $valid["phone"],
            "address" => $valid["address"],
            "shelter_id" => $id
        ]);
        $user = Users::find($id);
        $user->name = $valid['name'];
        $user->email = $valid['email'];
        $user->contact = $valid['contact'];
        $user->address = $valid['address'];
        $user->save();
        return redirect("/logout");
    }

    function Profile()
    {
        if (session()->has("shelterid")) {
            $shelter = Users::where("id", session("shelterid"))->first();
            $data = Shelters::where("shelter_id", session("shelterid"))->first();

            return view('Shelter.profile', ["shelter" => $shelter, "data" => $data]);

        } else {
            return redirect('/login')->with("reject", "Please Login First");
        }
    }

    function Dashboard()
    {
        if (session()->has("shelterid")) {
            $shelterid = session("shelterid");
            $totalpets = Adoption::where("shelterid", $shelterid)->count();
            $totallogs = Logs::where("shelterid", $shelterid)->count();
            $totaladopters = Adopters::whereHas('adoption', function ($q) use ($shelterid) {
                $q->where('shelterid', $shelterid);
            })->count();
            $pets = Logs::with('adoption.pet')
                ->whereHas('adoption', function ($q) use ($shelterid) {
                    $q->where('shelterid', $shelterid);
                })->get();
            return view('Shelter.home', ["pets"=>$pets,"totalpets" => $totalpets, "totallogs" => $totallogs,"totaladopters"=>$totaladopters]);
        } else {
            return redirect('/login');
        }
    }

    function SignUp(Request $request)
    {
        $valid = $request->validate([
            "name" => "required|alpha|min:3|max:15",
            "email" => "required|email",
            "password" => "required|min:4|confirmed",
            "contact_person" => "required|min:3",
            "phone" => "required|digits_between:10,15",
            "address" => "required"
        ]);

        $user = new Shelters();
        $user->name = $valid['name'];
        $user->email = $valid['email'];
        $user->password = Hash::make($valid['password']);
        $user->contact_person = $valid['contact_person'];
        $user->phone = $valid['phone'];
        $user->address = $valid['address'];

        if ($user->save()) {
            return redirect()->back()->with("success", "Registered Successfully");
        } else {
            return redirect()->back()->with("reject", "Registeration Failed");
        }
    }
}
