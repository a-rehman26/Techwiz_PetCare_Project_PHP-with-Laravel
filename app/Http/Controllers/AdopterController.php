<?php

namespace App\Http\Controllers;

use App\Models\Adopters;
use Illuminate\Http\Request;

class AdopterController extends Controller
{
    function MakeAdoption(Request $request,$id){
        if(session()->has("ownerid")){
            $valid = $request->validate([
                "adopter_name" => "required|min:3",
                "adopter_email" => "required|email",
                "adopter_phone" => "required|min:3",
                "message" => "required|min:3"
            ]);

            $adopter = new Adopters();
            $adopter->petid = $id;
            $adopter->adopter_name = $valid['adopter_name'];
            $adopter->adopter_email = $valid['adopter_email'];
            $adopter->adopter_phone = $valid['adopter_phone'];
            $adopter->message = $valid['message'];
            $adopter->status = "Contacted";
            $adopter->save();
            return redirect("/adoptepets");

        }else{
            return redirect("/logout")->with("success","Please Login First");
        }
    }

    function MyAdopters(){
        if(session()->has("shelterid")){
            $shelterid = session("shelterid");
            $adopters = Adopters::whereHas('adoption', function ($q) use ($shelterid) {
                $q->where('shelterid', $shelterid);
            })->get();
            return view("Shelter.adopter",["adopters"=>$adopters]);
        }else{
            return redirect("/logout")->with("success","Please Login First");
        }
    }
    function Approved($id){
        if(session()->has("shelterid")){
            $adopters = Adopters::find($id);
            $adopters->status = "Approved";
            $adopters->save();
            return redirect()->back()->with("success","Mail Sended to Adopter");
        }else{
            return redirect("/logout")->with("success","Please Login First");
        }
    }
    function Rejected($id){
        if(session()->has("shelterid")){
            $adopters = Adopters::find($id);
            $adopters->status = "Rejected";
            $adopters->save();
            return redirect()->back()->with("reject","Mail Sended to Adopter");
        }else{
            return redirect("/logout")->with("success","Please Login First");
        }
    }
}
