<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Event') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="ticketForm()">
            <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data"
                class="p-4 bg-white dark:bg-slate-800 rounded-md">
                @csrf
                <div class="grid gap-6 mb-6 grid-cols-2 md:grid-cols-1">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                            Event</label>
                        <input type="text" id="name" name="name"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="event laravel 11" value="{{ old('name') }}">
                        @error('name')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="category" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih
                            Category event</label>
                        <select id="category_id" name="category_id"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option>Choose a category</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="address"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Address</label>
                        <input type="text" id="address" name="address"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Jl.cikutra widyatama gedung a" value="{{ old('address') }}">
                        @error('address')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="city" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            city</label>
                        <input type="text" id="city" name="city"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Bandung" value="{{ old('city') }}">
                        @error('city')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                            for="file_input">Upload
                            file</label>
                        <input
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                            id="file_input" type="file" name="image">
                        @error('image')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="start_date"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Start
                            Date</label>
                        <input type="date" id="start_date" name="start_date"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('start_date') }}">
                        @error('start_date')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="end_date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End
                            Date</label>
                        <input type="date" id="end_date" name="end_date"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('end_date') }}">
                        @error('end_date')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="start_time"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Start
                            Time</label>
                        <input type="time" id="start_time" name="start_time"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('start_time') }}">
                        @error('start_time')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="end_time" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End
                            Time</label>
                        <input type="time" id="end_time" name="end_time"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Laravel event" value="{{ old('end_time') }}">
                        @error('end_time')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="description"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Tulis descripsi event">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="text-sm text-red-400">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="terms_conditions"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">terms_conditions</label>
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
                        <div class="card-body ">
                            <h2 class="card-title ">
                                <p x-text="ticket.name"></p>
                                <button type="button" @click="removeTicket(index)" class="btn btn-circle btn-sm p">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </h2>
                            <hr class="border-base-content border border-dashed">
                            <p x-text="ticket.description"></p>
                            <h2 class="flex justify-between items-center">
                                <div>
                                    quantity :<span class="text-gray-500" x-text="ticket.quantity"></span>
                                </div>
                                <div>
                                    Rp<span class="font-semibold" x-text="ticket.price"></span>
                                </div>
                            </h2>
                        </div>
                    </div>

                </template>

                <div>
                    <button type="button" @click="openModal"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Add
                        Ticket</button>
                </div>
                @error('tickets')
                <div class="text-sm text-red-400">{{ $message }}</div>
                @enderror

                <div>
                    <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Save</button>
                </div>
            </form>
            {{-- modal --}}
            <div x-show="isModalOpen" class="fixed inset-0 flex items-center justify-center z-50"
                style="background: rgba(0, 0, 0, 0.5);">

                <div class="bg-base-200 rounded-lg p-6 w-1/3">
                    <h2 class="text-lg font-medium mb-4">Add Ticket</h2>
                    <div>
                        <label for="ticket_name" class="block mb-2">Ticket Name</label>
                        <input type="text" x-model="newTicket.name" id="ticket_name"
                            class="input input-bordered border-base-content w-full " placeholder="regular" required>

                    </div>
                    <div>
                        <label for="ticket_description" class="block mb-2">Ticket Description</label>
                        <input type="text" x-model="newTicket.description" id="ticket_description"
                            class="input input-bordered border-base-content w-full " placeholder="1 day pass " required>

                    </div>
                    <div class="mt-2">
                        <label for="ticket_price" class="block mb-2">Ticket Price</label>
                        <input type="number" x-model="newTicket.price" id="ticket_price"
                            class="input input-bordered border-base-content w-full " placeholder="10.000" required>
                    </div>
                    <div class="mt-2">
                        <label for="ticket_quantity" class="block mb-2">Ticket Quantity</label>
                        <input type="number" x-model="newTicket.quantity" id="ticket_quantity"
                            class="input input-bordered border-base-content w-full " placeholder="20" required>
                    </div>
                    <div class="mt-4">
                        <button @click="addTicket" class="bg-blue-500 text-white rounded px-4 py-2">Save
                            Ticket</button>
                        <button @click="closeModal"
                            class="bg-gray-300 text-black rounded px-4 py-2 ml-2">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function ticketForm() {
                return {
                    tickets: [],
                    newTicket: {
                        name: '',
                        description: '',
                        price: '',
                        quantity: ''
                    },

                    isModalOpen: false,

                    openModal() {
                        this.isModalOpen = true;
                    },

                    closeModal() {
                        this.isModalOpen = false;
                        this.newTicket = {
                            name: '',
                            description: '',
                            price: '',
                            quantity: ''
                        }; // Reset the new ticket
                    },

                    addTicket() {
                        this.tickets.push({
                            ...this.newTicket
                        });

                        this.closeModal();
                    },

                    removeTicket(index) {
                        this.tickets.splice(index, 1);
                    },

                    submitForm() {
                        this.$refs.form.submit(); // Submit the form
                    }

                }

            }
        </script>
    </div>
</x-app-layout>