<x-submenu title="Actions">
    <x-submenu.item label="View">
        <x-slot:route><?=route('users.index')?></x-slot>
    </x-submenu.item>
    <x-submenu.item label="Create">
        <x-slot:route><?=route('users.create')?></x-slot>
    </x-submenu.item>
    <x-submenu.item label="Edit">
        <x-slot:route>
            </x-slot>
    </x-submenu.item>
    <x-submenu.item label="Delete">
        <x-slot:route>
            </x-slot>
    </x-submenu.item>
</x-submenu>