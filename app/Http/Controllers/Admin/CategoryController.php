<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(CategoryService $categories)
    {
        return Inertia::render('Admin/Categories', [
            'categories' => $categories->list(),
        ]);
    }

    public function store(StoreCategoryRequest $request, CategoryService $categories)
    {
        $categories->create($request->toData());

        return back();
    }

    public function destroy(Category $category, CategoryService $categories)
    {
        $categories->delete($category);

        return back();
    }
}
