<?php

namespace App\Http\Controllers;

use App\Models\Pizza;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\PizzaStoreRequest;
use Illuminate\Support\Facades\Response;
use App\Http\Requests\PizzaDeleteRequest;
use App\Http\Requests\PizzaUpdateRequest;

class PizzaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pizza.view', ['pizzas' => Pizza::with('category')->get(), 'categories' => Category::all()]);
    }

    public function adminIndex()
    {
        return view('pizza.viewadmin', ['pizzas' => Pizza::with('category')->get()]);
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
        Pizza::create([
            'name'         => $name,
            'description'  => $description,
            'small_price'  => $small_price,
            'medium_price' => $medium_price,
            'large_price'  => $large_price,
            'category_id'  => $category_model->id,
            'image_url'    => Storage::url($file_path),
        ]);
        return redirect()->route('pizza.view');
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
    public function edit(string $id = null)
    {
        if ($id != null && Pizza::where('id', $id)->exists()) {
            return view('pizza.edit', ['pizza' => Pizza::with('category')->get()->where('id', '=', $id)->first(), 'categories' => Category::all()]);
        } else {
            return view('pizza.editnone', ['pizzas' => Pizza::with('category')->get(), 'categories' => Category::all()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PizzaUpdateRequest $request)
    {
        $validated = $request->validated();
        $id        = $validated['id'];
        $pizza     = Pizza::where('id', $id)->firstOrFail();

        $name        = $validated['name'];
        $pizza->name = $name;

        $description        = $validated['description'];
        $pizza->description = $description;

        $small_price         = $validated['small_p'];
        $medium_price        = $validated['medium_p'];
        $large_price         = $validated['large_p'];
        $pizza->small_price  = $small_price;
        $pizza->medium_price = $medium_price;
        $pizza->large_price  = $large_price;

        $category           = $validated['category'];
        $category_model     = Category::where('id', $category)->firstOrFail();
        $pizza->category_id = $category_model->id;

        if (array_key_exists('image', $validated)) {
            $image     = $validated['image'];
            $file_path = 'pizzas/' . $name . '.' . $image->getClientOriginalExtension();
            Storage::disk('public')->put($file_path, file_get_contents($request->file('image')));
            $pizza->image_url = Storage::url($file_path);
        }

        $pizza->save();
        return redirect()->route('pizza.view');
    }

    /**
     * @param string $id
     */
    public function delete(string $id = null)
    {
        if ($id == null) {
            return view('pizza.delete', ['pizzas' => Pizza::with('category')->get()]);
        } else {
            return view('pizza.delete', ['pizzas' => Pizza::with('category')->get(), 'id' => $id]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PizzaDeleteRequest $request)
    {
        $validated = $request->validated();
        $name      = $validated['name'];
        $pizza     = Pizza::where('name', $name)->firstOrFail();
        $pizza->delete();
        return redirect()->route('pizza.view');
    }

    /**
     * Fetch details for the resource
     * @param string $id ID to fetch
     */
    public function fetch(string $id)
    {
        return Response::json(
            Pizza::with('category')
                ->get()
                ->where('id', '=', $id)
                ->first()
        );
    }
}
