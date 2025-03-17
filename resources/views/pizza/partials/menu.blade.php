<x-submenu title="Menu">
    <x-submenu.item label="View">
        <x-slot:route>{{ route('pizza.admin.view') }}</x-slot>
    </x-submenu.item>
    <x-submenu.item label="Create">
        <x-slot:route>{{ route('pizza.admin.create') }}</x-slot>
    </x-submenu.item>
    <x-submenu.item label="Edit">
        <x-slot:route>
            </x-slot>
    </x-submenu.item>
    <x-submenu.item label="Delete">
        <x-slot:route>{{ route('pizza.admin.delete') }}
            </x-slot>
    </x-submenu.item>
    <script>
    function editPizza(e) {
        e.preventDefault();
        const selected = document.querySelector('input[name="selected"]:checked');
        if (selected) {
            const name = selected.getAttribute('data-id');
            window.location.href = `/admin/pizza/edit/${name}`;
        } else {
            window.location.href = `/admin/pizza/edit`;
        }
    }
    document.getElementById('Edit').addEventListener('click', editPizza);

    function deletePizza(e) {
        e.preventDefault();
        const selected = document.querySelector('input[name="selected"]:checked');
        if (selected) {
            const name = selected.getAttribute('data-id');
            window.location.href = `/admin/pizza/delete/${name}`;
        } else {
            window.location.href = `/admin/pizza/delete`;
        }
    }
    document.getElementById('Delete').addEventListener('click', deletePizza);
    </script>
</x-submenu>