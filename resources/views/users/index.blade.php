<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Users') }}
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

        <fieldset class="fieldset dark:bg-gray-800 w-xs bg-base-100 border border-base-300 p-4 rounded-box flex-grow">
            <legend class="fieldset-legend text-xl">Users</legend>
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created At</th>
                        <th>Password Needs Reset</th>
                        <th>Is Admin</th>
                    </tr>
                </thead>
                @foreach ($users as $user)
                <tr>
                    <td>
                        <input type="checkbox" class="checkbox" />
                    </td>
                    <td><?=$user->name?></td>
                    <td><?=$user->email?></td>
                    <td><?=$user->created_at?></td>
                    <td>
                        @if ($user->password_needs_reset == 1)
                        <input type="checkbox" class="checkbox" disabled checked />
                        @else
                        <input type="checkbox" class="checkbox" disabled />
                        @endif
                    </td>
                    <td>
                        @if ($user->is_admin == 1)
                        <input type="checkbox" class="checkbox" disabled checked />
                        @else
                        <input type="checkbox" class="checkbox" disabled />
                        @endif
                    </td>
                </tr>
                @endforeach
            </table>
        </fieldset>
    </div>

</x-app-layout>