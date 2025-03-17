<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pizza') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        @include('pizza.partials.menu')

        <form action="<?=route('pizza.admin.update')?>" method="POST" enctype="multipart/form-data"
            class="flex-grow w-full">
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
                <div>
                    <x-input-select-label label="Select a pizza" id="pizzaSelect" name="id">
                        <option selected disabled value="none">Choose one</option>
                        @foreach ($pizzas as $pizza)
                        <option value="<?=$pizza->id?>"><?=$pizza->name?></option>
                        @endforeach
                    </x-input-select-label>
                    <span class="ml-2 loading loading-spinner hidden" id="loadingInfo"></span>
                </div>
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
                <button class="btn btn-primary mt-4" type="submit">Save Changes</button>
            </fieldset>
        </form>
    </div>
    <script>
    const pizzaSelect = document.getElementById("pizzaSelect");
    const name = document.querySelector('input[name="name"]');
    const description = document.querySelector('textarea[name="description"]');
    const small_p = document.querySelector('input[name="small_p"]');
    const medium_p = document.querySelector('input[name="medium_p"]');
    const large_p = document.querySelector('input[name="large_p"]');
    const category = document.querySelector('select[name="category"]');
    name.value = null;
    description.value = null;
    small_p.value = null;
    medium_p.value = null;
    large_p.value = null;
    category.value = null;
    pizzaSelect.value = "none";
    pizzaSelect.addEventListener("change", (e) => {
        document.querySelector('#loadingInfo').classList.remove('hidden');
        if (e.target.value === "none") {
            return;
        }
        fetch(`/pizza/data/${e.target.value}`)
            .then((res) => res.json())
            .then((data) => {
                name.value = data.name;
                description.value = data.description;
                small_p.value = data.small_price;
                medium_p.value = data.medium_price;
                large_p.value = data.large_price;
                category.value = data.category_id;
                document.querySelector('#loadingInfo').classList.add('hidden');
            });
    });
    </script>
</x-app-layout>