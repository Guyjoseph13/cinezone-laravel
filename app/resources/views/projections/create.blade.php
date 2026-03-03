@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Créer une projection</h1>

    <form action="{{ route('projections.store') }}" method="POST">
        @include('projections._form', ['projection' => new \App\Models\Projection()])
    </form>
</div>
@endsection
