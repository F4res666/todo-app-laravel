<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = auth()->user()
                            ->categories()
                            ->withCount('tasks')
                            ->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'  => 'required|string|max:50',
            'color' => 'required|string|max:20',
        ]);

        Category::create([
            'user_id' => auth()->id(),
            'name'    => $data['name'],
            'color'   => $data['color'],
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Category "'.$data['name'].'" created!');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        abort_if($category->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'name'  => 'required|string|max:50',
            'color' => 'required|string|max:20',
        ]);

        $category->update($data);

        return redirect()->route('categories.index')
                         ->with('success', 'Category updated!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_if($category->user_id !== auth()->id(), 403);

        // Set tasks in this category to no category
        $category->tasks()->update(['category_id' => null]);

        $name = $category->name;
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Category "'.$name.'" deleted.');
    }
}