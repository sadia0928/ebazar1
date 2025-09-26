<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Get dashboard overview content.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        return view('dashboard.dashboard');
    }

    /**
     * Get categories management content.
     *
     * @return \Illuminate\View\View
     */
    public function categories()
    {
        try {
            $categories = Category::withCount('products')->orderBy('status', 'DESC')->latest()->get();
            return view('dashboard.categories', compact('categories'));
        } catch (\Throwable $th) {
            return view('dashboard.categories')->with('error', 'Error loading categories: ' . $th->getMessage());
        }
    }

    /**
     * Get products management content.
     *
     * @return \Illuminate\View\View
     */
    public function products()
    {
        try {
            $products = Product::with('category:id,name')
                ->select('id','name','slug','image','featured','sku','price','selling_price','category_id','status','quantity')
                ->latest()
                ->get();

            return view('dashboard.products', compact('products'));
        } catch (\Throwable $th) {
            return view('dashboard.products')->with('error', 'Error loading products: ' . $th->getMessage());
        }
    }

    /**
     * Get customers management content.
     *
     * @return \Illuminate\View\View
     */
    public function customers()
    {
        try {
            $customers = User::where('role', 'customer')->latest()->get();
            return view('dashboard.customers', compact('customers'));
        } catch (\Throwable $th) {
            return view('dashboard.customers')->with('error', 'Error loading customers: ' . $th->getMessage());
        }
    }

    /**
     * Get orders management content.
     *
     * @return \Illuminate\View\View
     */
    public function orders()
    {
        try {
            $orders = Order::with('user:id,name,email')->latest()->get();
            return view('dashboard.orders', compact('orders'));
        } catch (\Throwable $th) {
            return view('dashboard.orders')->with('error', 'Error loading orders: ' . $th->getMessage());
        }
    }

    /**
     * Get settings content.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        $user = Auth::user();
        return view('dashboard.settings', compact('user'));
    }

    /**
     * Get section content via AJAX.
     *
     * @param string $section
     * @return \Illuminate\View\View
     */
    public function getSection($section)
    {
        $validSections = ['dashboard', 'categories', 'products', 'customers', 'orders', 'settings'];

        if (!in_array($section, $validSections)) {
            return view('dashboard.error', ['error' => 'Invalid section']);
        }

        try {
            switch ($section) {
                case 'dashboard':
                    return $this->dashboard();
                case 'categories':
                    return $this->categories();
                case 'products':
                    return $this->products();
                case 'customers':
                    return $this->customers();
                case 'orders':
                    return $this->orders();
                case 'settings':
                    return $this->settings();
                default:
                    return view('dashboard.error', ['error' => 'Section not found']);
            }
        } catch (\Throwable $th) {
            Log::error('Error loading section: ' . $section, [
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            
            return view('dashboard.error', ['error' => 'Error loading content: ' . $th->getMessage()]);
        }
    }
}
