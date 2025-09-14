<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    function SearchProducts(Request $request)
    {
        $text = $request->search;
        if (session()->has("ownerid")) {
            $products = Products::where(function ($q) use ($text) {
                $q->where('name', 'like', "%{$text}%")
                    ->orWhere('category', 'like', "%{$text}%")
                    ->orWhere('price', 'like', "%{$text}%")
                    ->orWhere('description', 'like', "%{$text}%");
            })->get();
            return view("products", ["products" => $products]);
        } else {
            return redirect("/login");
        }
    }

    function PetProducts()
    {
        if (session()->has("ownerid")) {
            $products = Products::all();
            return view("products", ["products" => $products]);
        } else {
            return redirect("/login");
        }
    }

    function Products()
    {
        if (session()->has("adminid")) {
            $products = Products::all();
            return view("AdminPanel.products", ["products" => $products]);
        } else {
            return redirect("/login");
        }
    }

    function DeteteProducts($id)
    {
        if (session()->has("adminid")) {
            $products = Products::destroy($id);
            return redirect()->back();
        } else {
            return redirect("/login");
        }
    }

    function FindProducts($id)
    {
        if (session()->has("adminid")) {
            $products = Products::find($id);
            return view("AdminPanel.editproducts", ["product" => $products]);

        } else {
            return redirect("/login");
        }
    }

    function EditProducts($id, Request $request)
    {
        if (session()->has("adminid")) {
            $valided = $request->validate([
                "name" => "required|min:3",
                "category" => "required|alpha",
                "price" => "required|integer",
                "description" => "required|min:3",
                "stock_quantity" => "required|min:3|integer",
            ]);
            $product = Products::find($id);
            $product->name = $valided['name'];
            $product->category = $valided['category'];
            $product->price = $valided['price'];
            $product->description = $valided['description'];
            $product->stock = $valided['stock_quantity'];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();

                $image->move(public_path('uploads/pets'), $imagename);
                $product->image = "uploads/pets/" . $imagename;
            }

            if ($product->save()) {
                return redirect('/admin/products');
            } else {
                return redirect()->back()->with('reject', 'Pet Updation Failed');
            }
        } else {
            return redirect("/login");
        }
    }

    function AddProduct(Request $request)
    {
        if ($request->hasFile('image')) {
            $valided = $request->validate([
                "name" => "required|min:3",
                "category" => "required|alpha",
                "price" => "required|integer",
                "description" => "required|min:3",
                'image' => 'required',
                "stock_quantity" => "required|min:3|integer",
            ]);
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/pets'), $imagename);

            $product = new Products();
            $product->name = $valided['name'];
            $product->category = $valided['category'];
            $product->price = $valided['price'];
            $product->description = $valided['description'];
            $product->image = 'uploads/pets/' . $imagename;
            $product->stock = $valided['stock_quantity'];
            if ($product->save()) {
                return redirect('/admin/products');
            } else {
                return redirect()->back()->with('reject', 'Products Registeration Failed');
            }
        } else {
            return redirect()->back()->with('reject', 'No Image');

        }
    }
}
