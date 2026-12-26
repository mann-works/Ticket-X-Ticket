<nav x-data="{ open: false }"
    class="bg-base-100 text-base-content border-b border-base-300">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-base-content" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('organizer'))
                        @if (auth()->user()->current_role_id === 2 || auth()->user()->current_role_id === 1)
                            <x-nav-link :href="route('events.index')" :active="request()->routeIs('events.index')">
                                {{ __('Events') }}
                            </x-nav-link>
                        @endif
                    @endif

                    @if (auth()->user()->hasRole('admin'))
                        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.index')">
                            {{ __('Categories') }}
                        </x-nav-link>

                        <x-nav-link :href="route('advertisement.index')" :active="request()->routeIs('advertisement.index')">
                            {{ __('Advertisement') }}
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                <!-- Theme Switcher -->
                <select
                    id="themeSwitcher"
                    data-theme-switcher
                    class="select select-bordered select-sm bg-base-100 text-base-content"
                    aria-label="Select theme">

                    <option value="light">☀️ Light</option>
                    <option value="dark">🌙 Dark</option>
                    <option value="cupcake">🧁 Cupcake</option>
                    <option value="dracula">🧛 Dracula</option>
                    <option value="emerald">💎 Emerald</option>
                    <option value="dim">🌑 Dim</option>

                </select>

                <div class="dropdown dropdown-end">
                    <button type="button" tabindex="0" class="btn btn-ghost btn-circle" aria-label="Open help">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9a3 3 0 115.657 1.3c-.49 1.1-1.885 1.7-2.385 2.7M12 17h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                    <div tabindex="0" class="dropdown-content menu bg-base-100 text-base-content rounded-box z-50 mt-3 w-72 p-3 shadow-lg border border-base-300">
                        <h3 class="font-bold px-2 py-1">Need help?</h3>
                        <p class="text-sm opacity-70 px-2 pb-2">Choose an event, select tickets, and complete checkout securely.</p>
                        <ul class="menu p-0">
                            <li><a href="{{ route('explore') }}">Explore events</a></li>
                            <li><a href="{{ route('tickets.index') }}">View my tickets</a></li>
                            <li><a href="{{ route('profile.edit') }}">Manage my profile</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-base-content bg-base-100 hover:bg-base-200 focus:outline-none transition">

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">

                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />

                                </svg>
                            </div>

                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('home')">
                            {{ __('Home') }}
                        </x-dropdown-link>

                        <x-dropdown-link href="#">
                            {{ __('Logged in as: :role', ['role' => Auth::user()->currentRole->name]) }}
                        </x-dropdown-link>

                        @if (auth()->user()->roles->count() > 1)
                            @foreach (auth()->user()->roles->where('id', '!=', auth()->user()->current_role_id) as $role)
                                <x-dropdown-link :href="route('switch.role', $role->id)">
                                    {{ __('Switch to :name', ['name' => $role->name]) }}
                                </x-dropdown-link>
                            @endforeach
                        @endif

                        <hr class="border-base-300 my-1" />

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>

            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-base-content hover:bg-base-200 focus:outline-none transition">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                        <path :class="{ 'hidden': open, 'inline-flex': !open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{ 'hidden': !open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

        </div>

        <!-- Mobile Theme Switcher -->
        <div class="px-4 py-3 border-t border-base-300">

            <label class="block text-sm font-medium mb-2">
                {{ __('Choose Theme') }}
            </label>

            <select id="mobileThemeSwitcher"
                data-theme-switcher
                class="select select-bordered select-sm w-full bg-base-100 text-base-content">

                <option value="light">☀️ Light</option>
                <option value="dark">🌙 Dark</option>
                <option value="cupcake">🧁 Cupcake</option>
                <option value="dracula">🧛 Dracula</option>
                <option value="emerald">💎 Emerald</option>
                <option value="dim">🌑 Dim</option>

            </select>

        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-base-300">

            <div class="px-4">

                <div class="font-medium text-base text-base-content">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-base-content/70">
                    {{ Auth::user()->email }}
                </div>

            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>
