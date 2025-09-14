<?php

namespace App\Http\Controllers;

use App\Models\Pets;
use Illuminate\Http\Request;

class PetController extends Controller
{

    function SearchPets(Request $request)
    {
        if (session()->has("ownerid")) {
            // Handle both GET and POST requests
            $text = $request->input('search', $request->query('search', ''));
            
            if (empty($text)) {
                // If no search term, return all pets
                $pets = Pets::where('owner_id', session('ownerid'))->get();
            } else {
                $pets = Pets::where('owner_id', session('ownerid'))
                    ->where(function ($q) use ($text) {
                        $q->where('name', 'like', "%{$text}%")
                            ->orWhere('species', 'like', "%{$text}%")
                            ->orWhere('breed', 'like', "%{$text}%")
                            ->orWhere('age', 'like', "%{$text}%")
                            ->orWhere('gender', 'like', "%{$text}%");
                    })->get();
            }
            return view("searchpets", ["pets" => $pets]);
        } else {
            return redirect("/login");
        }
    }

    function MyPets()
    {
        if (session()->has("ownerid")) {
            $pets = Pets::where("owner_id", session("ownerid"))->get();
            return view("mypets", ["pets" => $pets]);
        } else {
            return redirect("/login");
        }
    }

    function FindPet($id)
    {
        if (session()->has("ownerid")) {
            $pets = Pets::find($id);
            return view("editpet", ["pet" => $pets]);
        } else {
            return redirect("/login");
        }
    }

    function EditPet($id, Request $request)
    {
        if (session()->has("ownerid")) {

            $valided = $request->validate([
                "name" => "required|min:3|alpha",
                "species" => "required|min:3|alpha",
                "breed" => "required|min:3|alpha",
                "age" => "required|integer",
                "gender" => "required|min:3|alpha"
            ]);
            $pet = Pets::find($id);
            $pet->name = $valided["name"];
            $pet->species = $valided["species"];
            $pet->breed = $valided["breed"];
            $pet->age = $valided["age"];
            $pet->gender = $valided["gender"];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();

                $image->move(public_path('uploads/pets'), $imagename);
                $pet->image = "uploads/pets/" . $imagename;
            }

            if ($pet->save()) {
                return redirect('/mypets');
            } else {
                return redirect()->back()->with('reject', 'Pet Updation Failed');
            }
        } else {
            return redirect("/login");
        }
    }

    function AddPet(Request $request)
    {
        if ($request->hasFile('image')) {
            $valided = $request->validate([
                "name" => "required|min:3|alpha",
                "species" => "required|min:3|alpha",
                "breed" => "required|min:3|alpha",
                "age" => "required|integer",
                "gender" => "required|min:3|alpha",
                'image' => 'required',
            ]);
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/pets'), $imagename);

            $pet = new Pets();
            $pet->name = $valided["name"];
            $pet->species = $valided["species"];
            $pet->breed = $valided["breed"];
            $pet->age = $valided["age"];
            $pet->gender = $valided["gender"];
            $pet->image = "uploads/pets/" . $imagename;
            $pet->owner_id = session('ownerid');
            if ($pet->save()) {
                return redirect('/mypets');
            } else {
                return redirect()->back()->with('reject', 'Pet Registeration Failed');
            }
        } else {
            return "No Image";
        }
    }
    function DeletePet($id)
    {
        $pets = Pets::destroy($id);
        return redirect()->back()->with('reject', 'Delete Sucessfully');
    }
}
