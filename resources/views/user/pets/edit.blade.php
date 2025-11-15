@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6 text-center">Editar Mascota</h1>

<div class="w-full flex justify-center">
<form action="{{ route('my-pets.update', $pet) }}" method="POST" enctype="multipart/form-data"
      class="bg-white shadow rounded-xl p-6 w-full max-w-xl space-y-6">
    @csrf
    @method('PUT')

    @include('user.pets.form')
</form>

</div>

@endsection
