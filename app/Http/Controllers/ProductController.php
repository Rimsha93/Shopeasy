<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth')
        ];
    }

    public function frontendProducts(Request $request, $type = null)
    {
        $query = Product::query()->with('category');
        
        if ($type) {
            $query->whereHas('category', function($q) use ($type) {
                $q->where('type', $type);
            });
        }

        $products = $query->oldest()->get();
        
        if ($type === 'tech') {
            return view('tech', compact('products'));
        } elseif ($type === 'fashion') {
            return view('fashion', compact('products'));
        }elseif ($type === 'kitchenware') {
        return view('kitchenware', compact('products'));
        }
        
        return view('index', compact('products'));
    }

    public function techProducts()
    {
        $products = Product::whereHas('category', function($query) {
            $query->where('type', 'tech');
        })->get();

        return view('tech', compact('products'));
    }

    public function fashionProducts()
    {
        $products = Product::whereHas('category', function($query) {
            $query->where('type', 'fashion');
        })->get();

        return view('fashion', compact('products'));
    }

    public function kitchenwareProducts()
    {
        $products = Product::whereHas('categories', function($query) {
            $query->where('type', 'kitchenware');
        })->get();

        return view('kitchenware', compact('products'));
    }

    public function index(Request $request)
    {
        $search = $request->search;
        
        $products = Product::query()
            ->with('category')
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('price', 'like', "%$search%")
                    ->orWhere('id', 'like', "%".str_replace('PROD', '', $search)."%");
                });
            })
            ->oldest()
            ->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'table' => view('products.partials.products_rows', compact('products'))->render(),
                'pagination' => $products->hasPages() ? $products->withQueryString()->links('vendor.pagination.bootstrap-5')->toHtml() : ''
            ]);
        }

        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }      

    public function create(): View
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            if ($this->isDuplicateImage($image)) {
                return back()->withErrors(['image' => 'This image is already used for another product.'])->withInput();
            }

            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $data['image'] = $imageName;
        }

        $product = Product::create($data);

        return redirect()->route('products.index')
            ->withSuccess('New product is added successfully.');
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            if ($this->isDuplicateImage($image)) {
                return back()->withErrors(['image' => 'This image is already used for another product.'])->withInput();
            }
            
            if ($product->image && file_exists(public_path('uploads/'.$product->image))) {
                File::delete(public_path('uploads/'.$product->image));
            }

            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->withSuccess('Product is updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image && file_exists(public_path('uploads/'.$product->image))) {
            File::delete(public_path('uploads/'.$product->image));
        }

        $product->delete();

        return redirect()->route('products.index')
            ->withSuccess('Product is deleted successfully.');
    }

    private function isDuplicateImage($image): bool
    {
        $newImageHash = md5_file($image->getRealPath());

        $products = Product::all();

        foreach ($products as $product) {
            $imagePath = public_path('uploads/' . $product->image);
            if (file_exists($imagePath) && md5_file($imagePath) === $newImageHash) {
                return true;
            }
        }

        return false;
    }
}