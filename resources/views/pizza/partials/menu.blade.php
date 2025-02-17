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
    @if (Route::is('pizza.view'))
    <x-submenu.item label="Delete">
        <x-slot:route>
            </x-slot>
    </x-submenu.item>
    @endif
    <script>
    function editPizza(e) {
        e.preventDefault();
        const selected = document.querySelector('input[name="selected"]:checked');
        if (selected) {
            const name = selected.getAttribute('data-name');
            window.location.href = `/pizza/edit/${name}`;
        } else {
            window.location.href = `/pizza/edit`;
        }
    }
    document.getElementById('Edit').addEventListener('click', editPizza);
    </script>
</x-submenu>