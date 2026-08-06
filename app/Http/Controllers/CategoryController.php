<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = category::all();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        if (request()->hasFile('image')) {
            $data = $request->validated();
            $data['image'] = Storage::putFile('categories', $request->file('image'));
            $data['slug'] = Str::slug($request->name);
            category::create($data);
            return redirect()->route('categories.index');
        } else {
            return back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, category $category): RedirectResponse
    {
        $data = $request->validated();
        if (request()->hasFile('image')) {
            Storage::delete($category->image);
            $data['image'] = Storage::putFile('categories', $request->file('image'));
        }
        $data['slug'] = Str::slug($request->name);
        $category->update($data);
        return to_route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        Storage::delete($category->image);
        $category->delete();
        return to_route('categories.index');
    }
}
