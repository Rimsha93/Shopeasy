<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CategoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth')
        ];
    }

    public function index()
    {
        $categories = Category::oldest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $defaultTypes = ['index', 'tech', 'fashion', 'kitchenware'];
        $dbTypes = Category::select('type')->distinct()->pluck('type')->toArray();
        $types = array_unique(array_merge($defaultTypes, $dbTypes));
        return view('categories.create', compact('types'));
    }

    public function store(Request $request)
    {
        $type = $request->type === 'custom' ? $request->custom_type : $request->type;
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'type' => 'required',
        ]);
        $validated['type'] = $type;
        $validated['slug'] = \Str::slug($validated['name']);
        Category::create($validated);
        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $defaultTypes = ['index', 'tech', 'fashion', 'kitchenware'];
        $dbTypes = Category::select('type')->distinct()->pluck('type')->toArray();
        $types = array_unique(array_merge($defaultTypes, $dbTypes));
        return view('categories.edit', compact('category', 'types'));
    }

    public function update(Request $request, Category $category)
    {
        $type = $request->type === 'custom' ? $request->custom_type : $request->type;
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'type' => 'required',
        ]);
        $validated['type'] = $type;
        $validated['slug'] = \Str::slug($validated['name']);
        $category->update($validated);
        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}