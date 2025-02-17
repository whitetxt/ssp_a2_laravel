<?php
namespace App\Http\Controllers;

use App\Http\Requests\PizzaStoreRequest;
use App\Models\Category;
use App\Models\Pizza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PizzaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pizza.view', ['pizzas' => Pizza::with('category')->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pizza.create', ['categories' => Category::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PizzaStoreRequest $request)
    {
        $validated      = $request->validated();
        $name           = $validated['name'];
        $description    = $validated['description'];
        $small_price    = $validated['small_p'];
        $medium_price   = $validated['medium_p'];
        $large_price    = $validated['large_p'];
        $category       = $validated['category'];
        $category_model = Category::where('id', $category)->firstOrFail();
        $image          = $validated['image'];
        $file_path      = 'pizzas/' . $name . '.' . $image->getClientOriginalExtension();
        Storage::disk('public')->put($file_path, file_get_contents($request->file('image')));
        $pizza               = new Pizza;
        $pizza->name         = $name;
        $pizza->description  = $description;
        $pizza->small_price  = $small_price;
        $pizza->medium_price = $medium_price;
        $pizza->large_price  = $large_price;
        $pizza->category_id  = $category_model->id;
        $pizza->image_url    = Storage::url($file_path);
        $pizza->save();
        return redirect()->route('pizza.index');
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
        return view('pizza.edit', ['pizzas' => Pizza::with('category')->get()]);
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