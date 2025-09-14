<?php

namespace App\Http\Controllers;

use App\Models\Users;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    function EditProfile($id,Request $request){
        $valid = $request->validate([
            "name" => "required|alpha|min:3|max:15",
            "email" => "required|email",
            "contact" => "required",
            "address" => "required"
        ]);

        $user = Users::find($id);
        $user->name = $valid['name'];
        $user->email = $valid['email'];
        $user->address = $valid['address'];
        $user->contact = $valid['contact'];

        if ($user->save()) {
            return redirect("/logout")->with("success", "Profile Updated");
        } else {
            return redirect()->back()->with("reject", "Registeration Failed");
        }
    }

    function UserProfile(){
        if(!session()->has("ownerid")){
            return redirect("/login")->with("reject","Login Please for Profile");
        }else{
            $user = Users::where("id",session("ownerid"))->first();
            return view("OwnerPanel.profile",["user"=>$user]);
        }
    }

    function SignUp(Request $request)
    {
        $valid = $request->validate([
            "name" => "required|alpha|min:3|max:15",
            "email" => "required|email",
            "password" => "required|min:4|confirmed",
            "contact" => "required",
            "address" => "required",
            "user_role" => "required|string"
        ]);

        $user = new Users;
        $user->name = $valid['name'];
        $user->email = $valid['email'];
        $user->password = Hash::make($valid['password']);
        $user->address = $valid['address'];
        $user->contact = $valid['contact'];
        
        // Set role based on user_role selection
        if ($valid['user_role'] === 'veterinarian') {
            $user->role = "Veterinator";
        } elseif ($valid['user_role'] === 'shelter') {
            $user->role = "Shelter";
        } else {
            $user->role = "Owner"; // Default to Owner role
        }

        if ($user->save()) {
            return redirect("/login")->with("success", "Registered Successfully! Please login to continue.");
        } else {
            return redirect()->back()->with("reject", "Registration Failed");
        }
    }

    // Removed SignUpShelter and SignUpVet functions - now handled by main SignUp function

    function Login(Request $request)
    {
        $valid = $request->validate([
            "email" => "required|email",
            "password" => "required|min:4",
        ]);
        $user = Users::where('email', $valid['email'])->first();
        if (Hash::check($valid['password'], $user->password)) {
            if ($user->role == "Owner") {
                session([
                    'ownerid' => $user->id,
                    'ownername' => $user->name,
                    'ownerrole' => $user->role,
                ]);
                return redirect("/")->with("success", "Login Successfully");
            } else if ($user->role == "Veterinator") {
                session([
                    'veterinatorid' => $user->id,
                    'veterinatorname' => $user->name,
                    'veterinatorrole' => $user->role,
                ]);
                return redirect("/veterinator/home")->with("success", "Login Successfully");
            } else if ($user->role == "Shelter") {
                session([
                    'shelterid' => $user->id,
                    'sheltername' => $user->name,
                    'shelterrole' => $user->role,
                ]);
                return redirect("/shelter/home")->with("success", "Login Successfully");
            } else if ($user->role == "Admin") {
                session([
                    'adminid' => $user->id,
                    'adminname' => $user->name,
                    'adminrole' => $user->role,
                ]);
                return redirect("/admin/")->with("success", "Login Successfully");
            } else {
                return redirect()->back()->with("reject", "Login Failed");
            }
        } else {
            return redirect()->back()->with("reject", "Login Failed");
        }
    }

    function Logout()
    {
        session()->flush();
        return redirect("/login");
    }

    function ContactForm(Request $request)
    {
        try {
            $valid = $request->validate([
                "name" => "required|string|min:3|max:50",
                "email" => "required|email",
                "phone" => "nullable|string|max:20",
                "subject" => "required|string|max:100",
                "message" => "required|string|min:10|max:1000"
            ]);

            // Save contact form data to database
            Contact::create([
                'name' => $valid['name'],
                'email' => $valid['email'],
                'phone' => $valid['phone'],
                'subject' => $valid['subject'],
                'message' => $valid['message'],
                'status' => 'new'
            ]);
            
            return redirect("/contact")->with("success", "Thank you for your message! We'll get back to you within 2 hours.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect("/contact")->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect("/contact")->with("reject", "There was an error sending your message. Please try again.");
        }
    }
}
