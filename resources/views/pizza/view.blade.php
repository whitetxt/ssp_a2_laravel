<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pizza') }}
        </h2>
    </x-slot>
    <div class="flex px-16 flex-col">
        @if($errors->any())
        <div class="card card-sm shadow-sm bg-error text-error-content p-4 mt-4">
            <h2 class="card-title">There was an issue adding the pizza.</h2>
            @foreach($errors->all() as $error)
            <p>{{$error}}</p>
            @endforeach
        </div>
        @endif
        @if(session('success'))
        <div class="card card-sm shadow-sm bg-success text-success-content p-4 mt-4">
            <h2 class="card-title">{{ session('success') }}</h2>
        </div>
        @endif
        <fieldset class="fieldset dark:bg-base-300 w-full bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            <legend class="fieldset-legend text-xl">Filter</legend>
            <form class="filter" id="categoryFilter">
                <input class="btn btn-square" type="reset" value="×" />
                @foreach ($categories as $category)
                <input class="btn" type="radio" name="category" aria-label="{{ $category->name }}" />
                @endforeach
            </form>
        </fieldset>
        <fieldset class="fieldset dark:bg-base-300 w-full bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            @csrf
            <legend class="fieldset-legend text-xl">Pizzas</legend>

            @if (count($pizzas) != 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Small Price</th>
                        <th>Medium Price</th>
                        <th>Large Price</th>
                        <th>Category</th>
                        <th></th>
                    </tr>
                </thead>
                @foreach ($pizzas as $pizza)
                <tr data-category="{{ $pizza->category->name }}" class="pizza">
                    <td>
                        <div class="avatar">
                            <div class="h-12 w-12 rounded">
                                <img src="{{ $pizza->image_url }}" alt="Image of {{ $pizza->name }}" />
                            </div>
                        </div>
                    </td>
                    <td>{{ $pizza->name }}</td>
                    <td>{{ $pizza->description }}</td>
                    <td>£{{ $pizza->small_price }}</td>
                    <td>£{{ $pizza->medium_price }}</td>
                    <td>£{{ $pizza->large_price }}</td>
                    <td>{{ $pizza->category->name }}</td>
                    <td>
                        <form action="{{ route('order.add') }}" method="post"
                            class="flex flex-row gap-4 items-center justify-end">
                            @csrf
                            <input type="hidden" name="pizza_id" value="{{ $pizza->id }}" />
                            <label class="select w-fit">
                                <span class="label">Size</span>
                                <select class="select w-fit" name="size">
                                    <option value="small" selected>Small</option>
                                    <option value="medium">Medium</option>
                                    <option value="large">Large</option>
                                </select>
                            </label>
                            <label class="input w-fit">
                                <span class="label">Quantity</span>
                                <input type="number" class="w-min" name="quantity" value="1" />
                            </label>
                            <button type="submit" class="hover:cursor-pointer">
                                <span class="material-symbols-outlined text-success">
                                    add_shopping_cart
                                </span>
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </table>
            @else
            <div>
                <span class="text-primary text-2xl font-bold">No pizzas found!</span>
            </div>
            @endif
        </fieldset>
    </div>

    <script>
    const categoryFilter = document.querySelector("form#categoryFilter");
    const categoryButtons = categoryFilter.querySelectorAll("input");
    const pizzas = document.querySelectorAll("tr.pizza");

    categoryButtons.forEach(button => {
        button.addEventListener("click", filterPizzas);
    });

    function filterPizzas(e) {
        const categorySelect = e.target;
        const category = categorySelect.getAttribute("aria-label") === null ? "all" : categorySelect.getAttribute(
            "aria-label");

        pizzas.forEach(pizza => {
            if (category === "all") {
                pizza.style.display = "table-row";
            } else {
                if (pizza.dataset.category === undefined) {
                    pizza.style.display = "table-row";
                } else if (pizza.dataset.category === category) {
                    pizza.style.display = "table-row";
                } else {
                    pizza.style.display = "none";
                }
            }
        });
    }
    </script>

</x-app-layout>