<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create a User') }}
        </h2>
    </x-slot>
    <div class="flex gap-8 px-16 py-12">
        @include('users.partials.menu')

        <form action="<?php echo route('users.store')?>" method="POST" enctype="multipart/form-data"
            class="flex-grow w-full" id="userCreateForm">
            @csrf
            <fieldset class="fieldset dark:bg-base-300 bg-base-100 border border-base-300 pt-0 p-4 rounded-box w-full">
                <legend class="fieldset-legend text-xl">Create a user</legend>
                @if (count($errors) > 0)
                @foreach ($errors->all() as $message)
                <div class="w-full bg-error p-2 flex flex-col">
                    <span class="text-xl text-error-content">{{ $message }}</span>
                </div>
                @endforeach
                @endif
                @if (isset($success) && $success == true)
                <div class="w-full bg-success p-2">
                    <span class="text-xl text-success-content">User created!</span>
                </div>
                @endif
                <x-input-label label="Name" type="text" placeholder="Name" name="name" required></x-input-label>
                <x-input-label label="Email" type="text" placeholder="Email" name="email" required></x-input-label>
                <x-input-checkbox label="Is admin?" name="isAdmin"></x-input-checkbox>
                <x-input-label label="Temporary Password" type="password" name="tempPass" required></x-input-label>
                <x-input-label label="Password Confirmation" type="password" name="passConf" required></x-input-label>
                <button class="btn btn-primary mt-4" type="submit">Create User</button>
            </fieldset>
        </form>
    </div>

    <script>
    const form = document.getElementById("userCreateForm");
    const pass = document.querySelector("input[name='tempPass']");
    const passConf = document.querySelector("input[name='passConf']");
    form.addEventListener("submit", (e) => {
        if (pass.value !== passConf.value) {
            alert("Passwords do not match!");
            e.preventDefault();
        }
    })
    </script>
</x-app-layout>