@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6 text-center">Registrar Mascota</h1>

<div class="w-full flex justify-center">
    <form action="{{ route('my-pets.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white shadow rounded-xl p-6 w-full max-w-xl space-y-6">

        @csrf

        @include('user.pets.form')

    </form>
</div>

@endsection
