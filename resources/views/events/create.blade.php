<x-app-layout>
    <x-slot name="header">
        <h2 class="flex items-center gap-2 text-xl font-semibold text-base-content leading-tight">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Create Event') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" x-data="ticketForm()">
            <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data"
                class="rounded-box border border-base-300 bg-base-100 p-4 sm:p-6 shadow-sm">
                @csrf
                <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div>
                        <label for="name" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Nama Event</label>
                        <input type="text" id="name" name="name"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="event laravel 11" value="{{ old('name') }}">
                        @error('name')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="category_id" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M3 3h6l12 12-6 6L3 9V3z" />
                            </svg>
                            Pilih Category Event
                        </label>
                        <select id="category_id" name="category_id"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Choose a category</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            Address</label>
                        <input type="text" id="address" name="address"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Jl.cikutra widyatama gedung a" value="{{ old('address') }}">
                        @error('address')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="city" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 21h18M6 21V10l6-5 6 5v11M9 21v-6h6v6" />
                            </svg>
                            City
                        </label>
                        <input type="text" id="city" name="city"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Bandung" value="{{ old('city') }}">
                        @error('city')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content" for="file_input">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4-4a3 3 0 014.8 0l1.2 1.2M14 14l1.6-1.6a3 3 0 014.8 0L22 14M4 6h16v12H4V6z" /></svg>
                            Upload Event Image
                        </label>
                        <input
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                            id="file_input" type="file" name="image">
                        @error('image')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="start_date" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12H3V7a2 2 0 012-2z" /></svg>
                            Start Date</label>
                        <input type="date" id="start_date" name="start_date"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('start_date') }}">
                        @error('start_date')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="end_date" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12H3V7a2 2 0 012-2z" /></svg>
                            End Date
                        </label>
                        <input type="date" id="end_date" name="end_date"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('end_date') }}">
                        @error('end_date')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="start_time" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" /></svg>
                            Start Time</label>
                        <input type="time" id="start_time" name="start_time"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('start_time') }}">
                        @error('start_time')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="end_time" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" /></svg>
                            End Time</label>
                        <input type="time" id="end_time" name="end_time"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('end_time') }}">
                        @error('end_time')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="description" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10M4 18h7" /></svg>
                            Description
                        </label>
                        <textarea id="description" name="description" rows="4"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Tulis descripsi event">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="terms_conditions" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-1a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Terms &amp; Conditions
                        </label>
                        <textarea id="terms_conditions" name="terms_conditions" rows="4"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="1.celana panjang &#10;2.menggunakan">{{ old('terms_conditions') }}</textarea>
                        @error('terms_conditions')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <template x-for="(ticket, index) in tickets" :key="index">
                    <div class="card rounded-3xl t w-full shadow-xl bg-base-200 my-10 border border-base-content">
                        <input type="hidden" :name="'tickets[' + index + '][name]'" x-model="ticket.name">
                        <input type="hidden" :name="'tickets[' + index + '][description]' " x-model="ticket.description">
                        <input type="hidden" :name="'tickets[' + index + '][price]'" x-model="ticket.price">
                        <input type="hidden" :name="'tickets[' + index + '][quantity]'" x-model="ticket.quantity">
                        <div class="card-body">
                            <div class="flex flex-col gap-4 sm:flex-row">
                                <div class="w-full">
                                    <label for="ticket_name_1"
                                        class="label cursor-pointer justify-start gap-2">
                                        <span class="label-text">Ticket Name</span>
                                    </label>
                                    <input type="text" id="ticket_name_1"
                                        class="input-bordered input w-full"
                                        placeholder="General Admission"
                                        x-model="ticket.name">
                                </div>
                                <div class="w-full">
                                    <label for="ticket_price_1"
                                        class="label cursor-pointer justify-start gap-2">
                                        <span class="label-text">Price</span>
                                    </label>
                                    <input type="text" id="ticket_price_1"
                                        class="input-bordered input w-full"
                                        placeholder="100"
                                        x-model="ticket.price">
                                </div>
                            </div>
                            <div>
                                <label for="ticket_description_1"
                                    class="label cursor-pointer justify-start gap-2">
                                    <span class="label-text">Description</span>
                                </label>
                                <textarea id="ticket_description_1" rows="2"
                                    class="input-bordered input w-full"
                                    placeholder="Include benefits, access, etc."
                                    x-model="ticket.description"></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="removeTicket(index)"
                                    class="btn-error btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Remove Ticket
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
                <div class="mb-4 flex justify-end">
                    <button type="button" @click="openModal"
                        class="btn btn-primary mr-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 000 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 000-4V7a2 2 0 012-2z" /></svg>
                        Add Ticket
                    </button>
                </div>
                <div class="mb-6">
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3h12l4 4v14H3V3h2zm2 0v6h10V3M7 21v-8h10v8" /></svg>
                        Save Event
                    </button>
                </div>
            </form>

            <div x-show="isModalOpen"
                x-cloak
                x-transition
                @keydown.escape.window="closeModal()"
                class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="ticket-modal-title">

                <div class="fixed inset-0 bg-gray-950/70" @click="closeModal()"></div>

                <div class="relative w-full max-w-lg rounded-box border border-base-300 bg-base-100 p-6 shadow-xl">
                    <h2 id="ticket-modal-title" class="mb-5 flex items-center gap-2 text-lg font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 012 2v3a2 2 0 000 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 000-4V7a2 2 0 012-2z" />
                        </svg>
                        Add Ticket
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label for="ticket_name" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M3 3h6l12 12-6 6L3 9V3z" /></svg>
                                Ticket Name
                            </label>
                            <input type="text" id="ticket_name" class="input input-bordered w-full" placeholder="VIP Ticket" x-model.trim="newTicket.name">
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="new_ticket_price" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Price
                                </label>
                                <input type="number" min="0" id="new_ticket_price" class="input input-bordered w-full" placeholder="150" x-model="newTicket.price">
                            </div>

                            <div>
                                <label for="new_ticket_quantity" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 12h10M7 17h10M4 4h16v16H4V4z" /></svg>
                                    Quantity
                                </label>
                                <input type="number" min="1" id="new_ticket_quantity" class="input input-bordered w-full" placeholder="100" x-model="newTicket.quantity">
                            </div>
                        </div>

                        <div>
                            <label for="new_ticket_description" class="mb-2 flex items-center gap-2 text-sm font-medium text-base-content">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10M4 18h7" /></svg>
                                Description
                            </label>
                            <textarea id="new_ticket_description" rows="3" class="textarea textarea-bordered w-full" placeholder="Include benefits, access, etc." x-model.trim="newTicket.description"></textarea>
                        </div>

                        <p x-show="ticketError" x-text="ticketError" class="text-sm text-error" role="alert"></p>
                    </div>

                    <div class="mt-6 flex justify-end gap-2">
                        <button type="button" class="btn btn-ghost" @click="closeModal()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            Cancel
                        </button>
                        <button type="button" class="btn btn-primary" @click="addTicket()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Save Ticket
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>[x-cloak] { display: none !important; }</style>

    <script>
        function ticketForm() {
            return {
                tickets: @json(old('tickets', [])),
                isModalOpen: false,
                ticketError: '',
                newTicket: {
                    name: '',
                    description: '',
                    price: '',
                    quantity: ''
                },
                openModal() {
                    this.ticketError = '';
                    this.isModalOpen = true;
                    this.$nextTick(() => document.getElementById('ticket_name')?.focus());
                },
                closeModal() {
                    this.isModalOpen = false;
                    this.ticketError = '';
                    this.newTicket = { name: '', description: '', price: '', quantity: '' };
                },
                addTicket() {
                    if (!this.newTicket.name || this.newTicket.price === '' || !this.newTicket.quantity) {
                        this.ticketError = 'Name, price, and quantity are required.';
                        return;
                    }
                    if (Number(this.newTicket.price) < 0 || Number(this.newTicket.quantity) < 1) {
                        this.ticketError = 'Price must be zero or more and quantity must be at least one.';
                        return;
                    }
                    this.tickets.push({
                        name: this.newTicket.name,
                        description: this.newTicket.description,
                        price: Number(this.newTicket.price),
                        quantity: Number(this.newTicket.quantity)
                    });
                    this.closeModal();
                },
                removeTicket(index) {
                    this.tickets.splice(index, 1);
                }
            };
        }
    </script>
</x-app-layout>
