<x-main-layout>
    <div class="relative lg:row-span-2 lg:col-span-2 bg-base-300">
        <div class="absolute inset-px   "></div>
        <div class="relative flex h-full flex-col overflow-hidden ">
            <div class="px-8  py-8   sm:py-10 ">
                <p class="mb-4 text-2xl font-semibold tracking-tight max-lg:text-center ">Tickets</p>

                @foreach ($transactions as $ticket)
                    {{-- {{ $ticket->tickets->first()->pivot }} --}}
                    {{-- {{ $ticket->tickets->first() }} --}}
                    {{-- {{ $ticket }} --}}
                    @foreach ($ticket->tickets as $item)
                        <div
                            class="card card-compact rounded-xl my-2  shadow-sm w-full bg-base-200  border border-base-content ">
                            <div class="card-body ">
                                <h2 class="flex justify-between items-center">
                                    <div>
                                        <p class="text-xl font-semibold pb-2">
                                            {{ $item->name }}


                                        </p>
                                        <p class="text-md">
                                            {{ $item->description }}
                                        </p>

                                    </div>
                                    <span class="text-xl font-medium">


                                    </span>
                                    <span>item &times; {{ $item->pivot->quantity }}
                                    </span>

                                </h2>
                                <div class="flex justify-between items-center">

                                    <p><strong>Ticket:</strong> Rp
                                        {{ number_format($item->pivot->price, 0, ',', '.') }}
                                        <strong>Total:</strong> Rp
                                        {{ number_format($ticket->price, 0, ',', '.') }}
                                    </p>
                                    <span class="text-md">
                                        {{ $item->pivot->status }}</span>
                                </div>
                                <hr class=" border-base-content border-dashed ">
                                <div
                                    class="flex justify-between  w-full overflow-hidden border rounded-lg shadow-sm  border-gray-600">
                                    <a href="{{ route('eventDetail', $item->event_id) }}">

                                        <img src="{{ asset('/storage/' . $item->events->image) }}"
                                            class="object-cover w-auto h-48 aspect-video" />
                                    </a>
                                    <div class="p-8 flex justify-between w-full items-center ">

                                        <div>
                                            <a href="{{ route('eventDetail', $item->event_id) }}" class="block mb-3">
                                                <h5 class="text-xl font-semibold leading-none tracking-tight ">
                                                    {{ $item->events->name }}
                                                </h5>
                                            </a>
                                            <p class="text-sm ">
                                                <span>Date :</span>
                                                {{ \Carbon\Carbon::parse($item->events->start_date)->format('d M') }}
                                                -
                                                {{ \Carbon\Carbon::parse($item->events->end_date)->format('d M Y') }}
                                            </p>
                                            <p class="text-sm ">
                                                <span>Time :</span>
                                                {{ $item->events->start_time }} -
                                                {{ $item->events->end_time }} WIB
                                            </p>
                                            <p class=" text-sm ">
                                                <span>location :</span>
                                                {{ $item->events->address }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class=" text-xl  font=medium ">
                                                status {{ $ticket->status }}

                                            </p>

                                            @php
                                                $isPendingDisplayed = false; // Initialize a flag
                                            @endphp


                                            @foreach ($ticket->status as $status)
                                                @if ($status == 'pending' && !$isPendingDisplayed)
                                                    <a class="btn btn-primary w-full"
                                                        href="{{ route('checkout', $ticket->id) }}">
                                                        Bayar Ticket
                                                    </a>
                                                    @php
                                                        $isPendingDisplayed = true; // Set the flag to true after displaying
                                                    @endphp
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    @endforeach
                @endforeach
            </div>

        </div>

    </div>
    <div class="pointer-events-none absolute inset-px rounded-lg shadow ring-1 ring-black/5 lg:rounded-l-[2rem]">
    </div>
    </div>
</x-main-layout>
