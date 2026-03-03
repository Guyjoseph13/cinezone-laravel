<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="flex-1 p-10">
            <h1 class="text-2xl font-bold">Bienvenue sur le Dashboard</h1>
            <p class="mt-3">Gérez votre cinéma ici !</p>
        </div>
    </div>
    @extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-6">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white rounded shadow p-6 text-center">
            <p class="text-gray-600">Films</p>
            <p class="text-3xl font-bold text-blue-600">{{ $nbFilms }}</p>
        </div>
        <div class="bg-white rounded shadow p-6 text-center">
            <p class="text-gray-600">Salles</p>
            <p class="text-3xl font-bold text-green-600">{{ $nbSalles }}</p>
        </div>
        <div class="bg-white rounded shadow p-6 text-center">
            <p class="text-gray-600">Catégories</p>
            <p class="text-3xl font-bold text-purple-600">{{ $nbCategories }}</p>
        </div>
        <div class="bg-white rounded shadow p-6 text-center">
            <p class="text-gray-600">Projections</p>
            <p class="text-3xl font-bold text-red-600">{{ $nbProjections }}</p>
        </div>
    </div>
</div>
@endsection


</x-app-layout>
