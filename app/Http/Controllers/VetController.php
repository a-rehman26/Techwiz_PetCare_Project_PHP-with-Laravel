<?php

namespace App\Http\Controllers;

use App\Models\Users;
use App\Models\Veterinarians;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use function PHPUnit\Framework\isEmpty;

class VetController extends Controller
{
    function Dashboard()
    {
        if (session()->has("veterinatorid")) {
            return view('Veterinator.home');
        } else {
            return redirect('/login');
        }
    }

    function EditProfile(Request $request,$id){
        $valid = $request->validate([
            "name" => "required|alpha|min:3|max:15",
            "email" => "required|email",
            "contact" => "required",
            "address" => "required",
            "specialization" => "required|min:3",
            "experience" => "required|min:3",
            "available_slots" => "required|min:3"
        ]);

        $vet = Veterinarians::updateOrCreate(["vetid"=>$id],[
            "specialization" => $valid["specialization"],
            "experience" => $valid["experience"],
            "available_slots" => $valid["available_slots"],
            "vetid" => $id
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
        if (session()->has("veterinatorid")) {
            $vet = Users::where("id", session("veterinatorid"))->first();
            $vetdata = Veterinarians::where("vetid", session("veterinatorid"))->first();

            return view('Veterinator.profile', ["vet" => $vet, "vetdata" => $vetdata]);

        } else {
            return redirect('/login')->with("reject", "Please Login First");
        }
    }

    function SignUp(Request $request)
    {
        $valid = $request->validate([
            "name" => "required|alpha|min:3|max:15",
            "email" => "required|email",
            "password" => "required|min:4|confirmed",
            "specialization" => "required|min:3",
            "experience" => "required|min:3",
            "available_slots" => "required|min:3"
        ]);

        $user = new Veterinarians();
        $user->name = $valid['name'];
        $user->email = $valid['email'];
        $user->password = Hash::make($valid['password']);
        $user->specialization = $valid['specialization'];
        $user->experience = $valid['experience'];
        $user->available_slots = $valid['available_slots'];

        if ($user->save()) {
            return redirect()->back()->with("success", "Registered Successfully");
        } else {
            return redirect()->back()->with("reject", "Registeration Failed");
        }
    }
}
