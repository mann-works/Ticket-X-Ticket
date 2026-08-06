<x-main-layout>


    <div class="container  mx-auto">
        <h2 class="text-3xl font-semibold mt-6 mx-12 ">Discovery</h2>
        <span x-text="$request"></span>

        <div class="p-10 ">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                @forelse ($events as $event)
                    <div class="card rounded-2xl card-compact w-full  shadow-xl bg-base-100  ">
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


                @empty
                    <div class="w-full text-center my-12">

                        <p class="font-semibold text-3xl "> Event not found!</p>
                        <a href="/" class="block text-blue-600 text-xl">&laquo; back</a>
                    </div>
                @endforelse
            </div>
        </div>


        {{ $events->links() }}  
    </div>
</x-main-layout>
