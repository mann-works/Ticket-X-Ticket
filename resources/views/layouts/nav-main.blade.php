<div class="navbar min-h-16 bg-base-100">
    <div class="flex flex-1 items-center gap-2">
        <a href="/" class="btn btn-ghost h-10 min-h-10 text-2xl font-bold hover:rotate-6 hover:skew-x-6 hover:skew-y-12" aria-label="Ticket X Ticket home">.TXT</a>
        <form action="{{ route('explore') }}" method="GET" class="form-control relative flex items-center">
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            @if (request('organizer'))
                <input type="hidden" name="organizer" value="{{ request('organizer') }}">
            @endif

            <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-3 h-4 w-4 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="search" placeholder="Search events" name="search" id="search"
                value="{{ request('search') }}" aria-label="Search events"
                class="input input-bordered h-10 w-24 pl-9 md:w-48 lg:w-64" />
        </form>
    </div>
    <div class="flex items-center gap-2">
        <select data-theme-switcher class="select select-bordered h-10 min-h-10 select-sm" aria-label="Select theme">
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
                <p class="text-sm opacity-70 px-2 pb-2">Choose an event, select tickets, and complete checkout securely.</p>
                <ul class="menu p-0">
                    <li>
                        <a href="{{ route('explore') }}" class="gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Explore events
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('tickets.index') }}" class="gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 000 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 000-4V7a2 2 0 012-2z" />
                                </svg>
                                View my tickets
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h6a3 3 0 013 3v1" />
                                </svg>
                                Sign in
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>
    @if (Route::has('login'))

        <div class="flex-none gap-2">
            <ul class="menu menu-horizontal px-1">
                <li>
                    <a href="{{ route('explore') }}" class="gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Explore
                    </a>
                </li>
                <li>
                    <a href="{{ route('tickets.index') }}" class="gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 000 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 000-4V7a2 2 0 012-2z" />
                        </svg>
                        My Ticket
                    </a>
                </li>
            </ul>
            @auth
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                        <div class="w-10 rounded-full">
                            <img alt="{{ Auth::user()->name }}"
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" />
                        </div>
                    </div>

                    <ul tabindex="0"
                        class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 p-2 shadow">

                        <li>
                            <a href="{{ route('dashboard') }}">dashboard</a>
                        </li>
                        <li>
                            <a class="justify-between" href="{{ route('profile.edit') }}">
                                Profile
                                {{-- <span class="badge">New</span> --}}
                            </a>
                        </li>
                        <!-- Authentication -->
                        <li>

                            <form method="POST" action="{{ route('profile.roles') }}">
                                @csrf
                                <button type="submit">
                                    @if (auth()->user()->current_role_id === 3)
                                        switch to organizer
                                    @else
                                        switch to attendant
                                    @endif
                                </button>
                            </form>

                        </li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <li><a onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    href="{{ route('logout') }}">Logout</a></li>
                        </form>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium tracking-wide transition-colors duration-200 bg-base-100  border rounded-md  hover:text-neutral-700 border-neutral-600 hover:bg-neutral-100 active:bg-white focus:bg-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-neutral-200/60 focus:shadow-outline">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-neutral-950 hover:bg-neutral-900 focus:ring-2 focus:ring-offset-2 focus:ring-neutral-900 focus:shadow-outline focus:outline-none">
                    register
                </a>


                <!-- @if (Route::has('register'))
    @endif -->
            @endauth
        </div>
    @endif
</div>
