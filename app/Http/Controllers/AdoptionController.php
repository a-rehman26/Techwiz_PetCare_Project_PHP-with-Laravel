<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use Illuminate\Http\Request;

class AdoptionController extends Controller
{

    function EditPets(Request $request,$id)
    {
        if (session()->has("shelterid")) {
            $valid = $request->validate([
                "name" => "required|min:3",
                "species" => "required|min:3",
                "breed" => "required|min:3",
                "age" => "required|min:3",
                "gender" => "required|min:3",
                "status" => "required|min:3",
                "health_status" => "required|min:3",
                "description" => "required|min:3"
            ]);

            $pet = Adoption::find($id);
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();

                $image->move(public_path('uploads/adoptions'), $imagename);
                $pet->image = "uploads/adoptions/" . $imagename;
            }
            $pet->shelterid = session("shelterid");
            $pet->name = $valid['name'];
            $pet->species = $valid['species'];
            $pet->breed = $valid['breed'];
            $pet->age = $valid['age'];
            $pet->gender = $valid['gender'];
            $pet->status = $valid['status'];
            $pet->health_status = $valid['health_status'];
            $pet->description = $valid['description'];
            $pet->save();

            return redirect("/shelter/registerpets")->with("success", "Pet Registered");
        } else {
            return redirect('/login');
        }
    }

    function AllPets(){
        if(session()->has("ownerid")){
            $products = Adoption::all();
            return view("adoptepets",["products"=>$products]);
        }else{
            return redirect("/logout")->with("success","Please Login First");
        }
    }

    function SearchAdopte(Request $request){
        if(session()->has("ownerid")){
            // Handle both GET and POST requests
            $text = $request->input('search', $request->query('search', ''));
            
            if (empty($text)) {
                // If no search term, return all pets for adoption
                $products = Adoption::where('status', '!=', 'adopted')->get();
            } else {
                $products = Adoption::where(function ($q) use ($text) {
                    $q->where('name', 'like', "%{$text}%")
                        ->orWhere('species', 'like', "%{$text}%")
                        ->orWhere('breed', 'like', "%{$text}%")
                        ->orWhere('age', 'like', "%{$text}%")
                        ->orWhere('status', 'like', "%{$text}%")
                        ->orWhere('health_status', 'like', "%{$text}%")
                        ->orWhere('description', 'like', "%{$text}%")
                        ->orWhere('gender', 'like', "%{$text}%");
                })->get();
            }
            return view("adoptepets",["products"=>$products]);
        }else{
            return redirect("/logout")->with("success","Please Login First");
        }
    }

    function AddPets(Request $request)
    {
        if (session()->has("shelterid")) {
            $valid = $request->validate([
                "name" => "required|min:3",
                "species" => "required|min:3",
                "breed" => "required|min:3",
                "age" => "required|min:3",
                "gender" => "required|min:3",
                "status" => "required|min:3",
                "health_status" => "required|min:3",
                "description" => "required|min:3",
                "image" => "required"
            ]);

            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/adoptions'), $imagename);


            $pet = new Adoption();
            $pet->image = "uploads/adoptions/" . $imagename;
            $pet->shelterid = session("shelterid");
            $pet->name = $valid['name'];
            $pet->species = $valid['species'];
            $pet->breed = $valid['breed'];
            $pet->age = $valid['age'];
            $pet->gender = $valid['gender'];
            $pet->status = $valid['status'];
            $pet->health_status = $valid['health_status'];
            $pet->description = $valid['description'];
            $pet->save();

            return redirect("/shelter/registerpets")->with("success", "Pet Registered");
        } else {
            return redirect('/login');
        }
    }

    function FindPets($id)
    {
        if (session()->has("shelterid")) {
            $data = Adoption::find($id);
            return view("Shelter.editpets", ["pet" => $data]);
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function Pets()
    {
        if (session()->has("shelterid")) {
            $shelterid = session("shelterid");
            $data = Adoption::where("shelterid", $shelterid)->get();
            return view("Shelter.pets", ["pets" => $data]);
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }

    function DeletePets($id)
    {
        if (session()->has("shelterid")) {
            $delete = Adoption::destroy($id);
            return redirect()->back()->with("success", "Delete Successfully");
        } else {
            return redirect("/logout")->with("success", "Please Login First");
        }
    }
}
