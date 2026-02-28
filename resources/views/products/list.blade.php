@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Products List</h1>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ is_array($product) ? $product['id'] : $product->id }}</td>
                    <td>{{ is_array($product) ? $product['name'] : $product->name }}</td>
                    <td>{{ is_array($product) ? $product['category'] : $product->category }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No products found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
