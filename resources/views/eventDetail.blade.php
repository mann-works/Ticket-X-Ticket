<x-main-layout>

    <div class="shadow-2xl " x-data>

        <div class="pt-6 ">
            <nav aria-label="Breadcrumb">
                <ol role="list"
                    class="mx-auto flex max-w-2xl items-center space-x-2 px-4 sm:px-6 lg:max-w-7xl lg:px-8">
                    <li>
                        <div class="flex items-center">
                            <a href="/" class="mr-2 text-sm font-medium ">home</a>
                            <svg width="16" height="20" viewBox="0 0 16 20" fill="currentColor" aria-hidden="true"
                                class="h-5 w-4 text-gray-300">
                                <path d="M5.697 4.34L8.98 16.532h1.327L7.025 4.341H5.697z" />
                            </svg>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <a href="/discovery?category={{ $event->categories->slug }}"
                                class="mr-2 text-sm font-medium ">{{ $event->categories->name }}</a>
                            <svg width="16" height="20" viewBox="0 0 16 20" fill="currentColor"
                                aria-hidden="true" class="h-5 w-4 ">
                                <path d="M5.697 4.34L8.98 16.532h1.327L7.025 4.341H5.697z" />
                            </svg>
                        </div>
                    </li>

                    <li class="text-sm">
                        <a href="#" aria-current="page" class="font-medium ">{{ $event->name }}</a>
                    </li>
                </ol>
            </nav>

            <!-- Card Orgizer -->
            <div class="mx-auto mt-6  sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:gap-x-8 lg:px-8 0">
                <img src="{{ asset('/storage/' . $event->image) }}" alt="Model wearing plain white basic tee."
                    class="aspect-[16/9] size-full object-cover rounded-none lg:rounded-xl col-span-2">

                <div class="card card-compact rounded-none lg:rounded-lg shadow-none lg:shadow-md bg-base-200">
                    <div class="card-body">
                        <h2 class="card-title ">{{ $event->name }}
                            {{-- <div class="badge">category</div> --}}
                        </h2>
                        {{-- <hr class="border-base-300 ">
                        <hr class="border-base-300 "> --}}
                        <div class=" font-medium">
                            <p>
                                <span>Date :</span>
                                {{ \Carbon\Carbon::parse($event->start_date)->format('d M') }}
                                -
                                {{ \Carbon\Carbon::parse($event->end_date)->format('d M Y') }}
                            </p>

                            <p><span>Time :</span> {{ $event->start_time }} - {{ $event->end_time }} WIB</p>
                        </div>
                        <p class="-mt-2 text font-medium"><span>Location :</span> {{ $event->address }} </p>

                        <span>diseleggarkan oleh</span>
                        <div class="card-actions justify-start">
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
                    </div>
                </div>
                <div class=" lg:grid lg:grid-cols-1 lg:gap-y-8">

                </div>

            </div>

        </div>

        <div
            class="mx-auto  px-4 pb-16 pt-10 sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:grid-rows-[auto_auto_1fr] lg:gap-x-8 lg:px-8 lg:pb-24 lg:pt-4">
            <div class="lg:col-span-2 lg:col-start-1  lg:border-gray-200  " x-data="{
                tabSelected: 1,
                tabId: $id('tabs'),
                tabButtonClicked(tabButton) {
                    this.tabSelected = tabButton.id.replace(this.tabId + '-', '');
                    this.tabRepositionMarker(tabButton);
                },
                tabRepositionMarker(tabButton) {
                    this.$refs.tabMarker.style.width = tabButton.offsetWidth + 'px';
                    this.$refs.tabMarker.style.height = tabButton.offsetHeight + 'px';
                    this.$refs.tabMarker.style.left = tabButton.offsetLeft + 'px';
                },
                tabContentActive(tabContent) {
                    return this.tabSelected == tabContent.id.replace(this.tabId + '-content-', '');
                },
                tabButtonActive(tabContent) {
                    const tabId = tabContent.id.split('-').slice(-1);
                    return this.tabSelected == tabId;
                }
            }"
                x-init="tabRepositionMarker($refs.tabButtons.firstElementChild);" class="relative w-full max-w-sm">

                <div x-ref="tabButtons"
                    class="relative inline-grid items-center justify-center w-full h-10 grid-cols-2 p-1  border border-base-100 rounded-lg select-none shadow-md">
                    <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                        :class="{ '': tabButtonActive($el) }"
                        class="relative z-20 inline-flex items-center justify-center w-full h-8 px-3 text-sm font-medium transition-all rounded-md cursor-pointer whitespace-nowrap">Description</button>
                    <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                        :class="{ '': tabButtonActive($el) }"
                        class="relative z-20 inline-flex items-center justify-center w-full h-8 px-3 text-sm font-medium transition-all rounded-md cursor-pointer whitespace-nowrap">Tickets</button>

                    <div x-ref="tabMarker" class="absolute left-0 z-10 w-1/2 h-full duration-300 ease-out" x-cloak>
                        <div class="w-full h-full bg-base-100 rounded-md shadow-sm"></div>
                    </div>
                </div>
                <div
                    class="relative flex items-left justify-left w-full p-5 mt-2 text-xs  bg-base-200 rounded-md content shadow-md">

                    <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative ">
                        <div>
                            <h3 class="sr-only">Description</h3>

                            <div class="space-y-6">
                                <p class="text-base ">{{ $event->description }}</p>
                            </div>
                        </div>
                        <div class="mt-10">
                            <h2 class="text-xl font-medium ">Terms And Conditions</h2>

                            <div class="mt-4 space-y-6">
                                <p class="text-sm ">{{ $event->terms_conditions }}</p>
                            </div>
                        </div>

                    </div>

                    <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative w-full" x-cloak>
                        @foreach ($event->tickets as $ticket)
                            <div
                                class="card card-compact rounded-xl my-2  w-full  bg-base-100 border border-base-content ">
                                <div class="card-body ">
                                    <h2 class="flex justify-between items-center">
                                        <div>
                                            <p class="text-lg font-medium"> {{ $ticket->name }}</p>
                                            <p class="text-md">{{ $ticket->description }} </p>
                                        </div>
                                        <span class="">ticket left :{{ $ticket->quantity }}</span>
                                    </h2>
                                    <hr class=" border-base-content border-dashed ">

                                    <h2 class="flex justify-between items-center">
                                        <div>
                                            Rp<span class="font-medium">
                                                {{ $ticket->price }}</span>
                                        </div>
                                        <div>
                                        </div>
                                        <div>
                                            <button @click="$store.cart.add({{ $ticket }})" type="button"
                                                class="btn btn-ghost text-md">Add
                                                to
                                                cart</button>
                                        </div>
                                    </h2>
                                </div>
                            </div>
                        @endforeach

                    </div>



                </div>
            </div>

            <!-- Shooping Cart -->
            <div class="mt-4  lg:mt-0  rounded-lg  bg-base-200">
                <div class="m-8 text-center ">
                    <div class="flow-root" x-show="$store.cart.quantity">
                        <ul role="list" class="-my-6 divide-y-reverse divide-y divide-base-content">
                            <template x-for="(ticket,index) in $store.cart.tickets" x-keys="index">
                                <li class="flex mt-6  shadow-md">
                                    <div class="mx-4 flex flex-1 flex-col">
                                        <div>
                                            <div class="text-start  ">
                                                <h3>
                                                    <p class="font-medium text-lg" x-text="ticket.name"></p>
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500" x-text="ticket.description"></p>
                                                <p x-text="ticket.total"></p>
                                            </div>

                                        </div>
                                        <div class="flex justify-between my-4 ">
                                            <button id="remove"type="button" @click="$store.cart.remove(ticket.id)"
                                                class="  btn btn-circle btn-secondary text-sm min-h-6 h-6 w-6">
                                                &minus;</button>
                                            <p class="text-md"><span x-text="ticket.quantity"></span> ticket</p>
                                            <button id="add" @click="$store.cart.add(ticket)"
                                                class="  btn btn-circle btn-secondary text-sm min-h-6 h-6 w-6">
                                                &plus;</button>

                                        </div>

                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <h4 class="" x-show="!$store.cart.tickets.length"> Cart is empty </h4>
                </div>
                <div class="p-4">
                    <div class="flex justify-between text-base font-medium " x-show="$store.cart.quantity">
                        <p>total <span x-text="$store.cart.quantity"></span> ticket</p>
                        <p x-text="$store.cart.total">$262.00</p>

                    </div>
                    <div class="mt-6" x-show="$store.cart.tickets.length">
                        <form action="{{ route('checkout-process') }}" method="POST">
                            @csrf
                            <input type="hidden" name="tickets" x-model="JSON.stringify($store.cart.tickets)">
                            <button type="submit"
                                class="flex items-center justify-center w-full rounded-3xl btn btn-primary">Beli
                                Ticket</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("alpine:init", () => {
            Alpine.store("cart", {
                tickets: [],
                total: 0,
                quantity: 0,
                add(newTicket) {
                    const cartTicket = this.tickets.find((ticket) => ticket.id === newTicket.id);
                    if (!cartTicket) {
                        this.tickets.push({
                            ...newTicket,
                            quantity: 1,
                            total: newTicket.price
                        });
                        this.quantity++;
                        this.total += newTicket.price;
                    } else {
                        this.tickets = this.tickets.map((ticket) => {
                            if (ticket.id !== newTicket.id) {
                                return ticket;
                            } else {
                                ticket.quantity++;
                                ticket.total = ticket.price * ticket.quantity;
                                this.quantity++;
                                this.total += ticket.price;
                                return ticket;
                            }
                        })
                    }
                    console.log(this.tickets);
                },
                remove(id) {
                    const cartTicket = this.tickets.find((ticket) => ticket.id === id);

                    if (cartTicket.quantity > 1) {
                        this.tickets = this.tickets.map((ticket) => {
                            if (ticket.id !== id) {
                                return ticket;
                            } else {
                                ticket.quantity--;
                                ticket.total = ticket.price * ticket.quantity;
                                this.quantity--;
                                this.total -= ticket.price;
                                return ticket;
                            }
                        })
                    } else if (cartTicket.quantity === 1) {
                        this.tickets = this.tickets.filter((ticket) => ticket.id !== id);
                        this.quantity--;
                        this.total -= cartTicket.price;
                    }
                }
            });
        });
        const rupiah = (number) => {
            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                minimumFractionDigits: 0,
            }).format(number);
        };
    </script>
</x-main-layout>
