@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Modifier la projection</h1>

    <form action="{{ route('projections.update', $projection) }}" method="POST">
        @method('PUT')
        @include('projections._form')
    </form>
</div>
@endsection
