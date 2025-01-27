<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create a User') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        <div class="card bg-base-200 w-96 shadow-xl border border-base-300">
            <div class="card-body p-4">
                <h2 class="card-title">Actions</h2>
                <div class="divider py-0 my-0"></div>
                <div class="join join-vertical">
                    <a href="<?=route('users.create')?>" class="btn btn-outline join-item">
                        {{ __('Create') }}
                    </a>
                    <a href="" class="btn btn-outline join-item">Edit</a>
                    <a href="" class="btn btn-outline join-item">Delete</a>
                </div>
            </div>
        </div>

        <fieldset class="dark:bg-gray-800 w-xs bg-base-100 border border-base-300 pt-0 rounded-box flex-grow">
            <span class="hidden text-2xl bg-error text-error-content p-4" id="error"></span>
            <fieldset class="fieldset p-4 gap-2 flex flex-col">
                <label class="floating-label">
                    <span>Name</span>
                    <input type="text" placeholder="Name" class="input input-bordered w-full input-lg" name="name" />
                </label>
                <label class="floating-label">
                    <span>Email</span>
                    <input type="text" placeholder="Email" class="input input-bordered w-full input-lg" name="email" />
                </label>
                <label class="fieldset-label">
                    <input type="checkbox" class="checkbox checkbox-neutral checkbox-lg" name="isAdmin" />
                    <span class="text-lg">Is admin?</span>
                </label>
                <label class="floating-label">
                    <span>Temporary Password</span>
                    <input type="password" placeholder="Temporary Password" class="input input-bordered w-full input-lg"
                        name="tempPass" />
                </label>
                <label class="floating-label">
                    <span>Password Confirmation</span>
                    <input type="password" placeholder="Password Confirmation"
                        class="input input-bordered w-full input-lg" name="passConf" />
                </label>
                <button class="btn btn-primary mt-4" onclick="registerUser()">Create User</button>
    </div>
    </fieldset>
    </div>

    <script>
    function registerUser() {
        const name = document.querySelector('input[name="name"]').value;
        const email = document.querySelector('input[name="email"]').value;
        const isAdmin = document.querySelector('input[name="isAdmin"]').checked;
        const tempPass = document.querySelector('input[name="tempPass"]');
        const passConf = document.querySelector('input[name="passConf"]');

        if (tempPass.value != passConf.value) {
            document.getElementById('error').innerText = 'Passwords do not match';
            document.getElementById('error').classList.remove('hidden');
            return;
        }


    }
    </script>

</x-app-layout>