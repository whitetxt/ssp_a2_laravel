<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pizza') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        @include('pizza.partials.menu')

        <form action="<?=route('pizza.update')?>" method="POST" enctype="multipart/form-data" class="flex-grow w-full">
            @csrf
            <fieldset class="fieldset dark:bg-base-300 bg-base-100 border border-base-300 p-4 rounded-box w-full">
                <legend class="fieldset-legend text-xl">Edit a Pizza</legend>
                @if (count($errors) > 0)
                @foreach ($errors->all() as $message)
                <div class="w-full bg-error p-2 flex flex-col">
                    <span class="text-xl text-error-content">{{ $message }}</span>
                </div>
                @endforeach
                @endif
                @if (isset($success) && $success == true)
                <div class="w-full bg-success p-2">
                    <span class="text-xl text-success-content">Pizza created!</span>
                </div>
                @endif
                <x-input-select-label label="Select a pizza" id="pizzaSelect" name="id">
                    <option selected disabled value="none">Choose one</option>
                    @foreach ($pizzas as $pizza)
                    <option value="<?=$pizza->name?>"><?=$pizza->name?></option>
                    @endforeach
                </x-input-select-label>
                <x-input-label label="Pizza Name" type="text" placeholder="Pizza Name" name="name"></x-input-label>
                <x-input-textarea-label label="Description" name="description"></x-input-textarea-label>
                <fieldset class="fieldset flex flex-row gap-4">
                    <legend class="fieldset-legend">Prices (£)</legend>
                    <div class="join join-vertical">
                        <label class="input input-bordered flex items-center gap-2 join-item">
                            £
                            <input type="text" class="grow border-none" placeholder="Small Price" name="small_p" />
                        </label>
                        <label class="input input-bordered flex items-center gap-2 join-item">
                            £
                            <input type="text" class="grow border-none" placeholder="Medium Price" name="medium_p" />
                        </label>
                        <label class="input input-bordered flex items-center gap-2 join-item">
                            £
                            <input type="text" class="grow border-none" placeholder="Large Price" name="large_p" />
                        </label>
                    </div>
                </fieldset>
                <x-input-select-label label="Category" name="category">
                    <option disabled selected>Pick one</option>
                    @foreach ($categories as $category)
                    <option value="<?=$category->id?>"><?=$category->name?></option>
                    @endforeach
                </x-input-select-label>
                <fieldset class="fieldset w-full max-w-xs">
                    <legend class="fieldset-legend">Image</legend>
                    <input type="file" class="file-input file-input-bordered w-full max-w-xs" name="image" />
                </fieldset>
                <button class="btn btn-primary mt-4" type="submit">Add Pizza</button>
            </fieldset>
        </form>
    </div>
    <script>
    const pizzaSelect = document.getElementById("pizzaSelect");
    document.querySelector('input[name="name"]').value = null;
    document.querySelector('textarea[name="description"]').value = null;
    document.querySelector('input[name="small_p"]').value = null;
    document.querySelector('input[name="medium_p"]').value = null;
    document.querySelector('input[name="large_p"]').value = null;
    document.querySelector('select[name="category"]').value = null;
    pizzaSelect.value = "none";
    pizzaSelect.addEventListener("change", (e) => {
        if (e.target.value === "none") {
            return;
        }
        fetch(`/pizza/data/${e.target.value}`)
            .then((res) => res.json())
            .then((data) => {
                document.querySelector('input[name="name"]').value = data.name;
                document.querySelector('textarea[name="description"]').value = data.description;
                document.querySelector('input[name="small_p"]').value = data.small_price;
                document.querySelector('input[name="medium_p"]').value = data.medium_price;
                document.querySelector('input[name="large_p"]').value = data.large_price;
                document.querySelector('select[name="category"]').value = data.category_id;
            });
    });
    </script>
</x-app-layout>