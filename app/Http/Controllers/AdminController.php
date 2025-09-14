<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Users;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    function Dashboard()
    {
        if (session()->has("adminid")) {
            return view("AdminPanel.home");
        } else {
            return redirect("/login");
        }
    }

    function AllUsers(){
        $users = Users::all()->sort();
        return view("AdminPanel.allusers",["users"=>$users]);
    }

    function AllOrders(){
        $orders = Orders::with('owner')->get();
        return view("AdminPanel.allorders",["orders"=>$orders]);
    }
}
