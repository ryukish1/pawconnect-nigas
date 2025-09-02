@extends('admin.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Pets</h1>

    @livewire('admin.pet-table')
@endsection
