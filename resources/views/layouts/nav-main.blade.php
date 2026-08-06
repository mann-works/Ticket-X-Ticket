<div class="navbar bg-base-100">
    <div class="flex-1">
        <a href="/" class="btn btn-ghost text-2xl font-bold hover:rotate-6 hover:skew-x-6 hover:skew-y-12">.TXT</a>
        <div class="form-control">

            <form action="discovery">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                @if (request('organizer'))
                    <input type="hidden" name="organizer" value="{{ request('organizer') }}">
                @endif
                <input type="text" placeholder="Search" type="search" name="search" id="search"
                    class="input input-bordered w-24 md:w-auto" />

            </form>
        </div>
    </div>
    <label class="swap swap-rotate ">
        <!-- this hidden checkbox controls the state -->
        <input type="checkbox" class="theme-controller hidden" value="emerald" />

        <!-- sun icon -->
        <svg class="swap-off h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path
                d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z" />
        </svg>

        <!-- moon icon -->
        <svg class="swap-on h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path
                d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z" />
        </svg>
    </label>
    @if (Route::has('login'))

        <div class="flex-none gap-2">
            <ul class="menu menu-horizontal px-1">
                <li><a href="{{ route('explore') }}">Explore</a></li>
                <li><a href="{{ route('tickets.index') }}">MyTicket</a></li>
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
