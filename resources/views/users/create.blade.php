<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create a User') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        @include('users.partials.menu')

        <fieldset class="dark:bg-base-300 w-xs bg-base-100 border border-base-300 pt-0 rounded-box flex-grow">
            <span class="hidden block w-full text-xl bg-error text-error-content p-4" id="error"></span>
            <fieldset class="fieldset p-4 pt-0 gap-2 flex flex-col">
                <x-input-label label="Name" type="text" placeholder="Name" name="name"></x-input-label>
                <x-input-label label="Email" type="text" placeholder="Email" name="email"></x-input-label>
                <x-input-checkbox label="Is admin?" name="isAdmin"></x-input-checkbox>
                <x-input-label label="Temporary Password" type="password" name="tempPass"></x-input-label>
                <x-input-label label="Password Confirmation" type="password" name="passConf"></x-input-label>
                <button class="btn btn-primary mt-4" onclick="registerUser()">Create User</button>
            </fieldset>
        </fieldset>
    </div>

    <script>
    function registerUser() {
        const name = document.querySelector('input[name="name"]').value;
        const email = document.querySelector('input[name="email"]').value;
        const isAdmin = document.querySelector('input[name="isAdmin"]').checked;
        const tempPass = document.querySelector('input[name="tempPass"]');
        const passConf = document.querySelector('input[name="passConf"]');

        if (tempPass.value.length < 8) {
            document.getElementById('error').innerText = 'Password must be at least 8 characters';
            document.getElementById('error').classList.remove('hidden');
            return;
        }

        if (tempPass.value != passConf.value) {
            document.getElementById('error').innerText = 'Passwords do not match';
            document.getElementById('error').classList.remove('hidden');
            return;
        }


    }
    </script>

</x-app-layout>