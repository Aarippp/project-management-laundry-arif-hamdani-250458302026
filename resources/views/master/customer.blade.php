@extends('layouts.master')

@section('title', 'Customer')

@section('content')
<!-- Content -->
<div class="w-full lg:ps-72">
    <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
        

        {{-- tabel ini (tabel ini udah include modalform juga) --}}
        <!-- livewire di bawah ini mirip sama extends gitu buat nyambunginging ke livewire -->
        @livewire('components.customers.table') 
    </div>
</div>
<!-- End Content -->


{{-- <div id="hs-offcanvas-example"
    class="hs-overlay hs-overlay-open:translate-x-0 hidden translate-x-full fixed top-0 end-0 transition-all duration-300 transform h-full max-w-md w-full z-80 bg-white border-e border-gray-200 dark:bg-neutral-800 dark:border-neutral-700"
    role="dialog" tabindex="-1" aria-labelledby="hs-offcanvas-example-label">
    <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
        <h3 id="hs-offcanvas-example-label" class="font-bold text-gray-800 dark:text-white">
            Create new customer
        </h3>
        <button type="button"
            class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600"
            aria-label="Close" data-hs-overlay="#hs-offcanvas-example">
            <span class="sr-only">Close</span>
            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
            </svg>
        </button>
    </div>
    <div class="p-4">
        <form action="{{ route('master.customer.store') }}" method="POST" class="mt-4}}">
            @csrf
            <div class="w-full">
                <label for="input-label-name" class="block text-sm font-medium mb-2 dark:text-white">Nama Customer
                    :</label>
                <input type="name" name="name" id="input-label-name"
                    class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    placeholder="Customers name" required>
            </div>

            <div class="w-full">
                <label for="input-label-email" class="block text-sm font-medium mb-2 dark:text-white">Email
                    :</label>
                <input type="email" name="email" id="input-label-email"
                    class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    placeholder="Customers email">
            </div>

            <div class="w-full mt-4">
                <label for="input-label-phone" class="block text-sm font-medium mb-2 dark:text-white">No Telp
                    :</label>
                <input type="number" name="phone_number" id="input-label-phone"
                    class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    placeholder="Customers phone number" required>
            </div>

            <div class="w-full mt-4">
                <label for="textarea-label" class="block text-sm font-medium mb-2 dark:text-white">Address</label>
                <textarea id="textarea-label" name="address"
                    class="py-2 px-3 sm:py-3 sm:px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    rows="3" placeholder="Customers addres"></textarea>
            </div>
            <div class="mt-4">
                <button type="submit"
                    class="w-full py-2 px-3 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
                    Submit
                </button>
            </div>
        </form>


    </div>
</div> --}}
@endsection