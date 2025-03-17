<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pizza') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        @include('pizza.partials.menu')

        <form action="<?=route('pizza.admin.destroy')?>" method="POST" enctype="multipart/form-data"
            class="flex-grow w-full">
            @csrf
            <fieldset class="fieldset dark:bg-base-300 bg-base-100 border border-base-300 p-4 rounded-box w-full">
                <legend class="fieldset-legend text-xl">Delete a Pizza</legend>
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
                    <x-input-select-label label="Select a pizza" id="pizzaSelect" name="original_name">
                        <?php $found = false; ?>
                        @foreach ($pizzas as $pizza)
                        @if (isset($id) && $id == $pizza->id)
                        <option selected="selected" value="<?=$pizza->id?>"><?=$pizza->name?></option>
                        <?php $found = true; ?>
                        @else
                        <option value="<?=$pizza->id?>"><?=$pizza->name?></option>
                        @endif
                        @endforeach
                        @if (!$found)
                        <option selected disabled hidden value="none">Choose one</option>
                        @endif
                    </x-input-select-label>
                    <span class="ml-2 loading loading-spinner hidden" id="loadingInfo"></span>
                </div>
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
                        </tr>
                    </thead>
                    <tr id="pizzaInfo">
                        <td>
                            <div class="avatar">
                                <div class="h-12 w-12 rounded">
                                    <img src="" id="image" />
                                </div>
                            </div>
                        </td>
                        <td id="name"><?=$pizza->name?></td>
                        <td id="description"><?=$pizza->description?></td>
                        <td id="small_p">£<?=$pizza->small_price?></td>
                        <td id="medium_p">£<?=$pizza->medium_price?></td>
                        <td id="large_p">£<?=$pizza->large_price?></td>
                        <td id="category"><?=$pizza->category->name?></td>
                    </tr>
                </table>
                <input type="text" name="name" id="form_name" hidden>
                <button class="btn btn-warning mt-4" type="button" onclick="showWarning()">Delete Pizza</button>
                <div id="warningHero"
                    class="absolute z-10 top-0 left-0 hero bg-base-300 shadow-xl h-[50vh] w-[50vw] my-[25vh] mx-[25vw] hidden">
                    <div class="hero-content text-center">
                        <div class="p-16">
                            <h1 class="text-5xl font-bold">Are you sure you want to delete this pizza?</h1>
                            <table id="warningTable" class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Small Price</th>
                                        <th>Medium Price</th>
                                        <th>Large Price</th>
                                        <th>Category</th>
                                    </tr>
                                </thead>
                            </table>
                            <button class="btn btn-primary" type="button" onclick="hideWarning()">Cancel</button>
                            <button class="btn btn-warning">Delete</button>
                        </div>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
    <script>
    const pizzaSelect = document.getElementById("pizzaSelect");
    const image = document.getElementById('image');
    const name = document.getElementById('name');
    const form_name = document.getElementById('form_name');
    const description = document.getElementById('description');
    const small_p = document.getElementById('small_p');
    const medium_p = document.getElementById('medium_p');
    const large_p = document.getElementById('large_p');
    const category = document.getElementById('category');
    image.src = "";
    name.innerText = null;
    form_name.value = null;
    description.innerText = null;
    small_p.innerText = null;
    medium_p.innerText = null;
    large_p.innerText = null;
    category.innerText = null;
    @if(!$found)
    pizzaSelect.value = "none";
    @else
    pizzaSelect.value = "{{$id}}";
    updatePizzaInfo({
        // Use the select as the target, since this isn't a real event.
        'target': pizzaSelect
    });
    @endif
    pizzaSelect.addEventListener("change", updatePizzaInfo);

    function updatePizzaInfo(e) {
        document.querySelector('#loadingInfo').classList.remove('hidden');
        if (e.target.value === "none") {
            return;
        }
        fetch(`/pizza/data/${e.target.value}`)
            .then((res) => res.json())
            .then((data) => {
                image.src = data.image_url;
                name.innerText = data.name;
                form_name.value = data.name;
                description.innerText = data.description;
                small_p.innerText = '£' + data.small_price;
                medium_p.innerText = '£' + data.medium_price;
                large_p.innerText = '£' + data.large_price;
                category.innerText = data.category.name;
                document.querySelector('#loadingInfo').classList.add('hidden');
            });
    }

    const warningDiv = document.getElementById('warningHero');
    const warningTable = document.getElementById('warningTable');

    function showWarning() {
        const pizzaInfo = document.getElementById('pizzaInfo');
        const newInfo = pizzaInfo.cloneNode(true);
        warningTable.childNodes.forEach((child) => {
            if (child.nodeName.toLowerCase() == 'thead') return;
            warningTable.removeChild(child);
        });
        warningTable.appendChild(newInfo);
        warningDiv.classList.remove('hidden');
    }

    function hideWarning() {
        warningDiv.classList.add('hidden');
    }
    </script>
</x-app-layout>