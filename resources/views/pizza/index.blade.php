<x-app-layout>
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
            <legend class="fieldset-legend">Add a pizza</legend>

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
                <textarea class="textarea textarea-bordered h-24" placeholder="Pizza Description"></textarea>
            </label>

            <div class="join join-vertical">
                <input type="text" class="input input-bordered w-full">
                <input type="text" class="input input-bordered w-full">
                <input type="text" class="input input-bordered w-full">
            </div>

            <button class="btn btn-primary mt-4">Add Pizza</button>
        </fieldset>
    </div>

</x-app-layout>