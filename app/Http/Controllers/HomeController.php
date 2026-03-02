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
        $featuredProducts = collect();
        $customerInsights = null;

        if (auth()->user()->role_id === Role::ADMIN_ID) {
            $stats = [
                "pending_orders" => Order::where("is_done", 0)->where("status_id", 2)->count(),
                "customers" => User::where("role_id", Role::CUSTOMER_ID)->count(),
                "products" => Product::count(),
                "low_stock_products" => Product::where("is_archived", false)->where("stock", "<=", 5)->count(),
                "net_profit" => (int)Transaction::selectRaw("COALESCE(SUM(income),0) - COALESCE(SUM(outcome),0) AS net")->value("net"),
            ];
        } else {
            $featuredProducts = Product::where("is_archived", false)
                ->where("stock", ">", 0)
                ->withCount([
                    "order as completed_orders_count" => function ($query) {
                        $query->where("is_done", 1);
                    }
                ])
                ->orderByDesc("completed_orders_count")
                ->orderByDesc("id")
                ->limit(2)
                ->get();

            $reviewSummary = DB::table("reviews")
                ->selectRaw("COALESCE(AVG(rating), 0) AS avg_rating, COUNT(*) AS total_reviews")
                ->first();

            $customerInsights = [
                "active_products" => Product::where("is_archived", false)->count(),
                "avg_rating" => round((float)($reviewSummary->avg_rating ?? 0), 1),
                "total_reviews" => (int)($reviewSummary->total_reviews ?? 0),
            ];
        }

        return view("/home/index", compact("title", "stats", "featuredProducts", "customerInsights"));
    }

    public function customers()
    {
        $this->authorize("is_admin");

        $title = "Customers";
        $customers = User::with("role")->where("role_id", Role::CUSTOMER_ID)->latest()->get();

        return view("home/customers",  compact("title", "customers"));
    }
}
