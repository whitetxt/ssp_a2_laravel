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
            <fieldset class="fieldset dark:bg-base-300 bg-base-100 border border-base-300 pt-0 p-4 rounded-box w-full">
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
                <input type="text" name="id" value="{{ $pizza->id }}" hidden />
                <x-input-label label="Pizza Name" type="text" placeholder="Pizza Name" name="name"
                    value="{{ $pizza->name }}">
                </x-input-label>
                <x-input-textarea-label label="Description" name="description">{{ $pizza->description }}
                </x-input-textarea-label>
                <fieldset class="fieldset flex flex-row gap-4">
                    <legend class="fieldset-legend">Prices (£)</legend>
                    <div class="join join-vertical">
                        <label class="input input-bordered flex items-center gap-2 join-item">
                            £
                            <input type="text" class="grow border-none" placeholder="Small Price" name="small_p"
                                value="{{ $pizza->small_price }}" />
                        </label>
                        <label class="input input-bordered flex items-center gap-2 join-item">
                            £
                            <input type="text" class="grow border-none" placeholder="Medium Price" name="medium_p"
                                value="{{ $pizza->medium_price }}" />
                        </label>
                        <label class="input input-bordered flex items-center gap-2 join-item">
                            £
                            <input type="text" class="grow border-none" placeholder="Large Price" name="large_p"
                                value="{{ $pizza->large_price }}" />
                        </label>
                    </div>
                </fieldset>
                <x-input-select-label label="Category" name="category" value="{{ $pizza->category_id }}">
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
</x-app-layout>