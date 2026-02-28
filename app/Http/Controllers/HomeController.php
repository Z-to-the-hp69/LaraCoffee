<?php

namespace App\Http\Controllers;

use App\Models\{Role, User, Order, Product, Transaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Middleware\Authorize;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Home";

        $stats = null;
        if (auth()->user()->role_id === Role::ADMIN_ID) {
            $stats = [
                "pending_orders" => Order::where("is_done", 0)->where("status_id", 2)->count(),
                "customers" => User::where("role_id", Role::CUSTOMER_ID)->count(),
                "products" => Product::count(),
                "low_stock_products" => Product::where("is_archived", false)->where("stock", "<=", 5)->count(),
                "net_profit" => (int)Transaction::selectRaw("COALESCE(SUM(income),0) - COALESCE(SUM(outcome),0) AS net")->value("net"),
            ];
        }

        return view("/home/index", compact("title", "stats"));
    }

    public function customers()
    {
        $this->authorize("is_admin");

        $title = "Customers";
        $customers = User::with("role")->where("role_id", Role::CUSTOMER_ID)->latest()->get();

        return view("home/customers",  compact("title", "customers"));
    }
}
