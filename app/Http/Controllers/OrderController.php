<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\OrderItems;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    function Order()
    {
        $ownerId = session('ownerid');

        // Fetch cart items for this user
        $cartItems = Cart::with('product')
            ->where('ownerid', $ownerId)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('reject', 'Cart is empty!');
        }

        DB::beginTransaction();
        try {
            // Calculate total
            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item->qty * $item->product->price;
            }

            // Create order
            $order = Orders::create([
                'ownerid' => $ownerId,
                'totalamount' => $total,
            ]);

            $orders = Orders::where("ownerid", $ownerId)->latest()->first();

            // Insert order items
            foreach ($cartItems as $item) {
                OrderItems::create([
                    'orderid' => $order->id,
                    'productid' => $item->product_id,
                    'qty' => $item->qty,
                    'price_each' => $item->product->price,
                    'order_date' => DB::raw('CURRENT_TIMESTAMP')
                ]);
            }

            // Clear cart
            Cart::where('ownerid', $ownerId)->delete();

            DB::commit();

            return redirect('/')->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return 'Failed to place order: ' . $e->getMessage();
            // return redirect()->back()->with('reject', 'Failed to place order: ' . $e->getMessage());
        }
    }

    function ShoppingCart()
    {
        if (!session()->has("ownerid")) {
            return redirect("/login")->with("reject", "Please login first");
        } else {
            $cartitems = Cart::join('products', 'cart.product_id', '=', 'products.id')
                ->where('cart.ownerid', session('ownerid'))
                ->select('cart.*', 'products.name', 'products.price', 'products.image')
                ->get();

            return view('shoppingcart', ['items' => $cartitems]);
        }
    }

    function PlusQty($id)
    {
        $item = Cart::where("ownerid", session("ownerid"))
            ->where("id", $id)
            ->first();
        if ($item) {
            $item->qty += 1;
            $item->save();
            return redirect()->back()->with('success', 'Quantity Updated');
        }
    }
    function MinusQty($id)
    {
        $item = Cart::where("ownerid", session("ownerid"))
            ->where("id", $id)
            ->first();
        if ($item->qty > 1) {
            $item->qty -= 1;
            $item->save();
            return redirect()->back()->with('success', 'Quantity Updated');
        } else {
            return redirect()->back()->with('reject', 'You Can not Update Quantity');
        }
    }

    function DeleteCart($id)
    {
        Cart::destroy($id);
        return redirect()->back()->with('success', 'Product Removed From Cart');
    }

    function AddToCart($id)
    {
        if (!session()->has("ownerid")) {
            return redirect("/login")->with("reject", "Please login first");
        }

        $ownerid = session("ownerid");

        $existing = Cart::where("ownerid", $ownerid)
            ->where("product_id", $id)
            ->first();

        if ($existing) {
            $existing->qty += 1;
            $existing->save();
            return redirect()->back()->with("success", "Product quantity updated in cart");
        } else {
            $cart = new Cart();
            $cart->product_id = $id;
            $cart->ownerid = $ownerid;
            $cart->qty = 1;
            $cart->save();
            return redirect()->back()->with("success", "Product added to cart");
        }
    }

}
