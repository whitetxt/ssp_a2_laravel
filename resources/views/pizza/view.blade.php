<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pizza') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        @include('pizza.partials.menu')

        <fieldset class="fieldset dark:bg-base-300 w-xs bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            <legend class="fieldset-legend text-xl">Pizzas</legend>

            @if (count($pizzas) != 0)
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Small Price</th>
                        <th>Medium Price</th>
                        <th>Large Price</th>
                        <th>Category</th>
                    </tr>
                </thead>
                @foreach ($pizzas as $pizza)
                <tr>
                    <td>
                        <input type="radio" name="selected" class="radio radio-primary" data-name="<?=$pizza->name?>" />
                    </td>
                    <td>
                        <div class="avatar">
                            <div class="h-12 w-12 rounded">
                                <img src="<?=$pizza->image_url?>" alt="Image of <?=$pizza->name?>" />
                            </div>
                        </div>
                    </td>
                    <td><?=$pizza->name?></td>
                    <td><?=$pizza->description?></td>
                    <td>£<?=$pizza->small_price?></td>
                    <td>£<?=$pizza->medium_price?></td>
                    <td>£<?=$pizza->large_price?></td>
                    <td><?=$pizza->category->name?></td>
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

</x-app-layout>