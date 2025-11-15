@extends('admin.layout')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">
        Editar Producto
    </h1>

    <div class="w-full flex justify-center">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow p-8 w-full max-w-2xl space-y-6">
            @csrf
            @method('PUT')

            @include('admin.products.form')
        </form>
    </div>
@endsection
