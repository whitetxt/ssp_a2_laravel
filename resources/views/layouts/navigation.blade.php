<div class="navbar bg-base-300 shadow-sm p-4">
    <div class="navbar-start">
        <x-application-logo class="max-h-12 base-content fill-current"></x-application-logo>
    </div>
    <div class="navbar-center flex gap-4">
        <ul class="menu menu-horizontal px-1 gap-4">
            <li>
                <x-nav-link :href="route('pizza.view')"
                    :active="request()->routeIs('pizza.*') && !str_contains(Route::getCurrentRoute()->getName(), 'admin')">
                    {{ __('Pizza') }}
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('order.view')"
                    :active="request()->routeIs('order.*') && !(request()->routeIs('order.show') && request()->route()->parameter('id') == Auth::user()->current_order()->id)">
                    {{ __('Past Orders') }}
                </x-nav-link>
            </li>
            @if (Auth::user()->is_admin == 1)
            <div class="divider divider-horizontal"></div>
            <li>
                <x-nav-link :href="route('pizza.admin.view')" :active="request()->routeIs('pizza.admin.*')">
                    {{ __('Pizza Admin') }}
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    {{ __('Users') }}
                </x-nav-link>
            </li>
            @endif
        </ul>
    </div>
    <div class="navbar-end">
        <details class="dropdown dropdown-end">
            <summary class="m-1 flex flex-row justify-center items-center gap-2 base-content">
                <a class="btn btn-outline btn-accent relative"
                    href="{{ route('order.show', Auth::user()->current_order()) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e3e3e3">
                        <path
                            d="M221-120q-27 0-48-16.5T144-179L42-549q-5-19 6.5-35T80-600h190l176-262q5-8 14-13t19-5q10 0 19 5t14 13l176 262h192q20 0 31.5 16t6.5 35L816-179q-8 26-29 42.5T739-120H221Zm-1-80h520l88-320H132l88 320Zm260-80q33 0 56.5-23.5T560-360q0-33-23.5-56.5T480-440q-33 0-56.5 23.5T400-360q0 33 23.5 56.5T480-280ZM367-600h225L479-768 367-600Zm113 240Z" />
                    </svg>
                    <span
                        class="badge absolute -top-2 -right-2 badge-accent px-1.5">{{ array_sum(array_column(Auth::user()->current_order()->pizzas->toArray(), 'quantity')) }}</span>
                </a>
                <span></span>
                <span>{{ Auth::user()->name }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </summary>
            <ul class="menu dropdown-content bg-base-200 rounded-box z-1 w-32 p-2 shadow-2xl">
                <li>
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </li>
            </ul>
        </details>
    </div>
</div>