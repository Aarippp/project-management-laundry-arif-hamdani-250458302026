@extends('layouts.master')

@section('title', 'Service')

@section('content')
    <!-- Content -->
<div class="w-full lg:ps-72">
    <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
        {{-- tabel ini (tabel ini udah include modalform juga) --}}
        @livewire('components.service.table')
    </div>
</div>
<!-- End Content -->
@endsection