    <x-main-layout>

        <div class="carousel w-full">
            @foreach ($ads as $index => $advertise)
                <div id="{{ $advertise->name }}" class="carousel-item relative w-full">
                    <img src="{{ asset('/storage/' . $advertise->image) }}" class="max-h-72 size-full object-cover " />
                    <div class="absolute left-5 right-5 top-1/2 flex -translate-y-1/2 transform justify-between">
                        <a href="{{ $index === 0 ? '#' . $ads->last()->name : '#' . $ads[$index - 1]->name }}"
                            class="btn btn-circle">❮</a>
                        <a href="{{ $index === $ads->count() - 1 ? '#' . $ads[0]->name : '#' . $ads[$index + 1]->name }}"
                            class="btn btn-circle">❯</a>
                    </div>
                </div>
            @endforeach

        </div>


        <div class="container mx-auto">

            <h2 class="text-3xl font-semibold mt-6 mx-12 ">Latest Event</h2>
            <div class="overflow-x-scroll snap-x p-10 ">
                <div class="flex flex-nowrap  flex-row shrink-0 gap-4 ">
                    @foreach ($eventslatest as $event)
                        <div
                            class="card rounded-2xl card-compact min-w-72  max-w-80  shadow-xl bg-base-100 snap-start ">
                            <figure class="p-1  ">
                                <a href="{{ route('eventDetail', $event->id) }}">
                                    <img class="aspect-[16/10] w-full rounded-xl object-cover  "
                                        src="{{ asset('/storage/' . $event->image) }}" alt="Shoes" />
                                </a>
                            </figure>
                            <div class="card-body gap-2">
                                <a href="{{ route('eventDetail', $event->id) }}">
                                    <h2 class="card-title ">{{ $event->name }}
                                        {{-- <div class="badge">category</div> --}}
                                    </h2>
                                    <h2 class="flex justify-between items-center">
                                        <span class="text-gray-500">
                                            {{ \Carbon\Carbon::parse($event->start_date)->format('d M') }}
                                            -
                                            {{ \Carbon\Carbon::parse($event->end_date)->format('d M Y') }}
                                        </span>
                                    </h2>
                                    @if ($event->tickets->isNotEmpty())
                                        Rp.<span>
                                            {{ number_format($event->tickets->first()->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-gray-700">No tickets available</span>
                                    @endif
                                </a>
                                <hr class="border-base-300 ">
                                <a href="/discovery?organizer={{ $event->organizer->email }}">
                                    <div class="card-actions justify-start   border-base-200 ">
                                        <h2 class="flex  items-center gap-2">
                                            <div class="avatar">
                                                <div class="w-6 rounded-full ">
                                                    <img
                                                        src="https://ui-avatars.com/api/?name={{ urlencode($event->organizer->name) }}&background=random" />
                                                </div>
                                            </div>
                                            <span class="text-md ">{{ $event->organizer->name }}</span>
                                        </h2>
                                    </div>
                                </a>

                            </div>

                        </div>
                    @endforeach
                </div>
            </div>


            <div class="flex flex-col w-full h-full p-8 ">
                <div x-data x-init="$nextTick(() => {
                    $refs.content.appendChild($refs.item.cloneNode(true));
                });"
                    class="w-full overflow-hidden text-lg italic tracking-wide text-white uppercase bg-gray-900 sm:text-xs md:text-sm lg:text-base xl:text-xl rounded-t-2xl">
                    <div class="relative w-full mx-auto overflow-hidden max-w-7xl">
                        <div class="absolute left-0 z-20 w-40 h-full bg-gradient-to-r from-gray-900 to-transparent">
                        </div>
                        <div class="absolute right-0 z-20 w-40 h-full bg-gradient-to-l from-gray-900 to-transparent">
                        </div>
                        <div x-ref="content" class="flex animate-marquee">
                            <div x-ref="item"
                                class="flex items-center justify-center flex-shrink-0 w-full py-2 space-x-2 container-block-02">
                                <div>Ticket X Ticket</div>
                                <div class="hidden sm:inline two">Created By</div>
                                <div class="hidden lg:inline three">Group 4</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-data x-init="$nextTick(() => {
                    $refs.content.appendChild($refs.item.cloneNode(true));
                });"
                    class="w-full overflow-hidden text-lg italic tracking-wide text-white uppercase bg-gray-900 sm:text-xs md:text-sm lg:text-base xl:text-xl rounded-b-2xl">
                    <div class="relative w-full mx-auto overflow-hidden max-w-7xl">
                        <div class="absolute left-0 z-20 w-40 h-full bg-gradient-to-r from-gray-900 to-transparent">
                        </div>
                        <div class="absolute right-0 z-20 w-40 h-full bg-gradient-to-l from-gray-900 to-transparent">
                        </div>
                        <div x-ref="content" class="flex animate-marquee-reverse">
                            <div x-ref="item"
                                class="flex items-center justify-center flex-shrink-0 w-full py-2 space-x-2 container-block-02">
                                <div> <span class="hidden sm:inline">TICKET X TICKET</span>
                                </div>
                                <div class="hidden sm:inline two">dibuat oleh</div>
                                <div class="hidden lg:inline three">kelompok 4</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <style>
            /*
             *  This is the marquee animation styles.
             *  Instead of adding this CSS you may wish to implement in your tailwind config.
             *  Learn more in the marquee Tailwind Config section
             */
            @keyframes marquee {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-100%);
                }
            }

            @keyframes marquee-reverse {
                0% {
                    transform: translateX(-100%);
                }

                100% {
                    transform: translateX(0);
                }
            }

            .animate-marquee {
                animation: marquee 20s linear infinite;
            }

            .animate-marquee-reverse {
                animation: marquee-reverse 20s linear infinite;
            }
        </style>

        <style>
            /*
             *  This is a container query used for the demo that does not need to be included
             */
            .container-block-02 {
                container-type: inline-size;
            }

            @container (max-width: 1100px)

                {

                .container-block-02 *:nth-child(2),
                .container-block-02 *:nth-child(3) {
                    display: none;
                }
            }

            @container (max-width: 1100px)

                {
                .container-block-02>div {
                    font-size: 12px !important;
                }
            }
        </style>


        <div class="container mx-auto">
            <h2 class="text-3xl font-semibold mt-6 mx-12 ">Event Starting Soon</h2>
            <div class="overflow-x-scroll snap-x p-10 ">
                <div class="flex flex-nowrap  flex-row shrink-0 gap-4 ">
                    @foreach ($eventsstart as $event)
                        <div
                            class="card rounded-2xl card-compact min-w-72  max-w-80  shadow-xl bg-base-100 snap-start ">
                            <figure class="p-1  ">
                                <a href="{{ route('eventDetail', $event->id) }}">
                                    <img class="aspect-[16/10] w-full rounded-xl object-cover  "
                                        src="{{ asset('/storage/' . $event->image) }}" alt="Shoes" />
                                </a>
                            </figure>
                            <div class="card-body gap-2">
                                <a href="{{ route('eventDetail', $event->id) }}">
                                    <h2 class="card-title ">{{ $event->name }}
                                        {{-- <div class="badge">category</div> --}}
                                    </h2>
                                    <h2 class="flex justify-between items-center">
                                        <span class="text-gray-500">
                                            {{ \Carbon\Carbon::parse($event->start_date)->format('d M') }}
                                            -
                                            {{ \Carbon\Carbon::parse($event->end_date)->format('d M Y') }}
                                        </span>
                                    </h2>
                                    @if ($event->tickets->isNotEmpty())
                                        Rp.<span>
                                            {{ number_format($event->tickets->first()->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-gray-700">No tickets available</span>
                                    @endif
                                </a>
                                <hr class="border-base-300 ">
                                <a href="/discovery?organizer={{ $event->organizer->email }}">
                                    <div class="card-actions justify-start   border-base-200 ">
                                        <h2 class="flex  items-center gap-2">
                                            <div class="avatar">
                                                <div class="w-6 rounded-full ">
                                                    <img
                                                        src="https://ui-avatars.com/api/?name={{ urlencode($event->organizer->name) }}&background=random" />
                                                </div>
                                            </div>
                                            <span class="text-md ">{{ $event->organizer->name }}</span>
                                        </h2>
                                    </div>
                                </a>

                            </div>

                        </div>
                    @endforeach
                </div>
            </div>


        </div>
    </x-main-layout>
