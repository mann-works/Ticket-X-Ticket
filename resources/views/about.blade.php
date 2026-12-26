<x-main-layout>
    <div class="mx-auto flex min-h-[70vh] max-w-2xl items-center justify-center px-6 py-12">
        <div class="card w-full bg-base-100 shadow-xl">
            <div class="card-body items-center text-center">
                <div class="mb-2 rounded-full bg-primary/10 p-4 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>

                <h1 class="card-title text-3xl">Ticket X Ticket</h1>
                <p class="text-base-content/70">Created by</p>

                <div class="divider my-2"></div>

                <div class="w-full space-y-3">
                    <div class="rounded-box bg-base-200 px-4 py-3 font-medium">Firman Setiadi - 230611114</div>
                    <div class="rounded-box bg-base-200 px-4 py-3 font-medium">Muhammad Syamil Yanfa - 23061110</div>
                </div>

                <div class="card-actions mt-4">
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Back to home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
