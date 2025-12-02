@extends('layouts.master')

@section('title', 'User Management')

@section('content')

<!-- Content -->
<div class="w-full lg:ps-72">
    <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">

        <!-- Grid -->
        @livewire('components.user.widget')

        {{-- tabel ini (tabel ini udah include modalform juga) --}}
        @livewire('components.user.table')
    </div>
</div>
<!-- End Content -->
    
@endsection


