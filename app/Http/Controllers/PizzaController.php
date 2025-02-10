<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pizza;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class PizzaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pizza.view', ['pizzas' => Pizza::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($success = null, $error = null)
    {
        return view('pizza.create', ['categories' => Category::all(), 'success' => $success, 'error' => $error]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$request->has(['name', 'description', 'small_p', 'medium_p', 'large_p', 'image'])) {
            return $this->create(false, 'Please fill all the fields');
            // return view('pizza.create', ['success' => false, 'error' => 'Please fill all the fields']);
        }
        $name = $request->string('name')->trim();
        $description = $request->string('description')->trim();
        $small_price = $request->input('small_p');
        $medium_price = $request->input('medium_p');
        $large_price = $request->input('large_p');
        $category = $request->integer('category');
        $category_model = Category::where('id', $category)->firstOrFail();
        $image = $request->file('image');
        $file_path = 'public/pizzas/' . $name . '.' . $image->getClientOriginalExtension();
        Storage::disk('local')->put($file_path, file_get_contents($request->file('image')));
        $pizza = new Pizza;
        $pizza->name = $name;
        $pizza->description = $description;
        $pizza->small_price = $small_price;
        $pizza->medium_price = $medium_price;
        $pizza->large_price = $large_price;
        $pizza->category_id = $category_model->id;
        $pizza->image_url = $file_path;
        $pizza->save();
        return $this->create(true);
        return view('pizza.create', ['success' => true]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}