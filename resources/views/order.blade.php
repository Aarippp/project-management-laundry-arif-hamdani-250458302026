@extends('layouts.master')

@section('title', 'Transaction')

@section('content')

<!-- Content -->
<div class="w-full lg:ps-72">
    <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">

        <!-- Grid -->
        @livewire('components.order.widget')

        {{-- tabel ini (tabel ini udah include modalform juga) --}}
        @livewire('components.order.table')
    </div>
</div>
<!-- End Content -->
    
@endsection


