<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Advertisement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateCategoryRequest;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $advertisement = Advertisement::all();
        return view('advertisement.index', compact('advertisement'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('advertisement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        if (request()->hasFile('image')) {
            $data = $request->validated();
            $data['image'] = Storage::putFile('advertisement', $request->file('image'));
            $data['slug'] = Str::slug($request->name);
            advertisement::create($data);
            return redirect()->route('advertisement.index');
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
    public function edit(Advertisement $advertisement): View

    {

        // The $advertisement variable is automatically resolved by Laravel

        return view('advertisement.edit', compact('advertisement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, advertisement $advertisement): RedirectResponse
    {
        $data = $request->validated();

        if (request()->hasFile('image')) {
            Storage::delete($advertisement->image);
            $data['image'] = Storage::putFile('categories', $request->file('image'));
        }
        $data['slug'] = Str::slug($request->name);
        $advertisement->update($data);
        return to_route('advertisement.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Advertisement $advertisement)
    {
        Storage::delete($advertisement->image);
        $advertisement->delete();
        return to_route('advertisement.index');
    }
}
