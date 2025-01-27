<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pizza') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        <div class="card bg-base-200 w-96 shadow-xl border border-base-300">
            <div class="card-body p-4">
                <h2 class="card-title">Menu</h2>
                <div class="divider py-0 my-0"></div>
                <div class="join join-vertical">
                    <a href="" class="btn btn-outline join-item">View</a>
                    <a href="" class="btn btn-outline join-item">Create</a>
                    <a href="" class="btn btn-outline join-item">Edit</a>
                    <a href="" class="btn btn-outline join-item">Delete</a>
                </div>
            </div>
        </div>

        <fieldset class="fieldset dark:bg-gray-800 w-xs bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            <legend class="fieldset-legend text-xl">Add a pizza</legend>

            <label class="form-control w-full">
                <div class="label">
                    <span class="label-text">Pizza Name</span>
                </div>
                <input type="text" placeholder="Pizza Name" class="input input-bordered w-full" />
            </label>

            <label class="form-control">
                <div class="label">
                    <span class="label-text">Description</span>
                </div>
                <textarea class="textarea textarea-bordered min-h-24" placeholder="Pizza Description"></textarea>
            </label>

            <label class="form-control">
                <div class="label">
                    <span class="label-text">Prices (£)</span>
                </div>
                <div class="join join-vertical">
                    <label class="input input-bordered flex items-center gap-2 join-item">
                        £
                        <input type="text" class="grow border-none" placeholder="Small Price" />
                    </label>
                    <label class="input input-bordered flex items-center gap-2 join-item">
                        £
                        <input type="text" class="grow border-none" placeholder="Medium Price" />
                    </label>
                    <label class="input input-bordered flex items-center gap-2 join-item">
                        £
                        <input type="text" class="grow border-none" placeholder="Large Price" />
                    </label>
                </div>
            </label>

            <label class="form-control w-full max-w-xs">
                <div class="label">
                    <span class="label-text">Category</span>
                </div>
                <select class="select select-bordered">
                    <option disabled selected>Pick one</option>
                    <option value="meat">Meat</option>
                    <option value="vegetarian">Vegetarian</option>
                    <option value="vegan">Vegan</option>
                    <option value="gf">Gluten Free</option>
                </select>
            </label>

            <label class="form-control w-full max-w-xs">
                <div class="label">
                    <span class="label-text">Image</span>
                </div>
                <input type="file" class="file-input file-input-bordered w-full max-w-xs" />
            </label>

            <button class="btn btn-primary mt-4">Add Pizza</button>
        </fieldset>
    </div>

</x-app-layout>