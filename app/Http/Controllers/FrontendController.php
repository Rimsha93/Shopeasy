<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $products = Product::with('category')->latest()->take(8)->get();
        
        return view('frontend.home', compact('products'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function tech()
    {
        $products = Product::with('category')->whereHas('category', function($query) {
            $query->where('type', 'tech');
        })->latest()->get();
        
        return view('frontend.tech', compact('products'));
    }

    public function fashion()
    {
        $products = Product::with('category')->whereHas('category', function($query) {
            $query->where('type', 'fashion');
        })->latest()->get();
        
        return view('frontend.fashion', compact('products'));
    }

    public function kitchenware()
    {
        $products = Product::with('category')->whereHas('category', function($query) {
            $query->where('type', 'kitchenware');
        })->latest()->get();
        
        return view('frontend.kitchenware', compact('products'));
    }

    public function product($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();
        
        return view('frontend.product', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $previousUrl = url()->previous();
        $products = Product::with('category')
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
                if (is_numeric($query)) {
                    $q->orWhere('price', $query);
                }
            })
            ->latest()
            ->get();
        return view('frontend.search', compact('products', 'query', 'previousUrl'));
    }

    public function faqs()
    {
        return view('frontend.faqs');
    }

    public function shippingPolicy()
    {
        return view('frontend.shipping-policy');
    }

    public function returnsRefunds()
    {
        return view('frontend.returns-refunds');
    }

    public function privacyPolicy()
    {
        return view('frontend.privacy-policy');
    }
} 