<div class="navbar bg-base-300 shadow-sm p-4">
    <div class="navbar-start">
        <x-application-logo class="max-h-12 base-content fill-current"></x-application-logo>
    </div>
    <div class="navbar-center flex gap-4">
        <ul class="menu menu-horizontal px-1 gap-4">
            <li>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('pizza.view')"
                    :active="request()->routeIs('pizza.*') && !str_contains(Route::getCurrentRoute()->getName(), 'admin')">
                    {{ __('Pizza') }}
                </x-nav-link>
            </li>
            <li>
                <x-nav-link :href="route('order.show', Auth::user()->current_order())"
                    :active="request()->routeIs('order.*')">
                    {{ __('Order') }}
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
                <span>{{ Auth::user()->name }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </summary>
            <ul class="menu dropdown-content bg-base-100 rounded-box z-1 w-32 p-2 shadow-sm">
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