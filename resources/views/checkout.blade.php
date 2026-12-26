<x-main-layout>
    <!-- component -->


    <div class="mx-auto max-w-2xl px-6 lg:max-w-7xl lg:px-8 ">
        <div class="grid gap-4 sm:my-16 lg:grid-cols-3 lg:grid-rows-2">
            <div class="relative lg:row-span-2 lg:col-span-2">
                <div class="absolute inset-px shadow-lg rounded-lg bg-base-200 lg:rounded-l-[2rem]"></div>
                <div
                    class="relative flex h-full flex-col overflow-hidden rounded-[calc(theme(borderRadius.lg)+1px)] lg:rounded-l-[calc(2rem+1px)]">
                    <div class="px-8  py-8  sm:py-10">
                        <p class="mb-4 text-2xl font-semibold tracking-tight max-lg:text-center">Detail
                            Pesanan</p>
                        <div
                            class="flex items-center w-full overflow-hidden bg-base-100 border rounded-lg shadow-sm border-base-content">
                            <img src="{{ asset('/storage/' . $tickets->first()->ticket->events->image) }}"
                                class="object-cover w-auto sm:h-48 aspect-video h-20" />
                            {{-- {{ $tickets->first()->ticket->events->image }} --}}
                            <div class="p-8">
                                <a href="#_" class="block mb-3">
                                    <h5 class="text-xl font-semibold leading-none tracking-tight ">
                                        {{ $tickets->first()->ticket->events->name }}</h5>
                                </a>
                                <p class="text-sm ">
                                    {{ \Carbon\Carbon::parse($tickets->first()->ticket->events->start_date)->format('d M') }}
                                    -
                                    {{ \Carbon\Carbon::parse($tickets->first()->ticket->events->end_date)->format('d M Y') }}
                                </p>
                                <p class="text-sm ">
                                    {{ $tickets->first()->ticket->events->start_time }} -
                                    {{ $tickets->first()->ticket->events->end_time }} WIB</p>
                                <p class=" text-sm ">
                                    {{ $tickets->first()->ticket->events->address }}
                                </p>

                            </div>
                        </div>

                        <div class="card ">
                            <div
                                class="card-header flex justify-between border-t p-2 border-b border-base-content my-4">
                                <h5>Jenis Ticket</h5>
                                <h5>jumlah</h5>
                            </div>

                            @foreach ($tickets as $ticket)
                                <div
                                    class="card card-compact rounded-xl my-2  w-full  bg-base-100 border border-base-content">
                                    <div class="card-body ">
                                        <h2 class="flex justify-between items-center">
                                            <div>
                                                <p class="text-lg font-medium"> {{ $ticket->name }}</p>
                                                <p class=" text-md">{{ $ticket->description }}</p>
                                            </div>
                                            <span class="text-md">x:{{ $ticket->quantity }}</span>
                                        </h2>
                                        <hr class=" border-base-content border-dashed ">
                                        <p><strong>Price per Ticket:</strong> Rp
                                            {{ number_format($ticket->price, 0, ',', '.') }} </p>

                                    </div>
                                </div>
                            @endforeach

                        </div>

                    </div>

                </div>
                <div
                    class="pointer-events-none absolute inset-px rounded-lg shadow ring-1 ring-black/5 lg:rounded-l-[2rem]">
                </div>
            </div>


            <div class="relative lg:row-span-2">
                <div
                    class="absolute inset-px rounded-lg bg-base-200 shadow-lg max-lg:rounded-b-[2rem] lg:rounded-r-[2rem]">
                </div>
                <div
                    class="relative flex h-full flex-col overflow-hidden rounded-[calc(theme(borderRadius.lg)+1px)] max-lg:rounded-b-[calc(2rem+1px)] lg:rounded-r-[calc(2rem+1px)]">
                    <div class="px-8 pb-3 pt-8 sm:px-10 sm:pb-0 sm:pt-10">
                        <p class="mb-4 text-2xl font-medium tracking-tight max-lg:text-center">Detail
                            Harga</p>

                        <!-- Display Transaction Details -->
                        <div class="card mb-4">
                            <div class="flex justify-between">
                                <h5>Transaction ID: </h5>
                                <span>{{ $transaction->id }}</span>

                            </div>
                            <div class="flex justify-between">
                                <strong>Status:</strong>
                                @php
                                    $checkoutStatus = is_object($transaction->status) && property_exists($transaction->status, 'value')
                                        ? $transaction->status->value
                                        : (string) $transaction->status;
                                @endphp
                                <p>{{ ucfirst($checkoutStatus) }}</p>
                            </div>
                            <div class="flex justify-between">
                                <strong>Harga Total:</strong>
                                <p>Rp
                                    {{ number_format($transaction->price, 0, ',', '.') }}</p>
                            </div>


                            <div class="mt-4 w-full">
                                <button id="pay-button" class="btn btn-primary w-full">Pay Now</button>
                            </div>
                        </div>
                    </div>

                </div>
                <div
                    class="pointer-events-none absolute inset-px rounded-lg shadow ring-1 ring-black/5 max-lg:rounded-b-[2rem] lg:rounded-r-[2rem]">
                </div>
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
    </script>
    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function() {
            // SnapToken acquired from previous step
            snap.pay('<?= $transaction->snap_token ?>', {
                // Optional
                onSuccess: function(result) {
                    /* You may add your own js here, this is just example */
                    window.location.href = '{{ route('checkout-success', $transaction->id) }}';
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                },
                // Optional
                onPending: function(result) {
                    /* You may add your own js here, this is just example */
                    document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                },
                // Optional
                onError: function(result) {
                    /* You may add your own js here, this is just example */
                    document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                }
            });
        };
    </script>

</x-main-layout>
