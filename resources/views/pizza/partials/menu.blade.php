<x-submenu title="Menu">
    <x-submenu.item label="View">
        <x-slot:route><?=route('pizza.view')?></x-slot>
    </x-submenu.item>
    <x-submenu.item label="Create">
        <x-slot:route><?=route('pizza.create')?></x-slot>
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