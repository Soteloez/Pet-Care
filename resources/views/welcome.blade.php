@extends('layouts.app')

@section('content')


    <div class="bg-gradient-to-r from-green-500 ...">
        ...
    </div>

    <h3 class="text-2xl font-bold ...">❤️ Ofertas Destacadas</h3>
    <div class="grid ...">
        @foreach ($products as $product)
        @endforeach
    </div>

  
    <div class="mt-8">
        {{ $products->links() }}
    </div>

@endsection
