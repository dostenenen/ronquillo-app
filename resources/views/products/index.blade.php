@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Products</h1>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    {{-- Note: If $products is a set of arrays, use ['id'] --}}
                    {{-- If they are objects, use ->id --}}
                    <td>{{ is_array($product) ? $product['id'] : $product->id }}</td>
                    <td>{{ is_array($product) ? $product['name'] : $product->name }}</td>
                    <td>{{ is_array($product) ? $product['category'] : $product->category }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h1>Tasks</h1>
    <ul>
        @foreach ($tasks as $task)
            <li>{{ $task }}</li>
        @endforeach
    </ul>

    <p>Global Variables:</p>
    <p>{{ $sharedVariable }}</p>
    <p>Product Key: {{ $productKey }}</p>
</div>
@endsection