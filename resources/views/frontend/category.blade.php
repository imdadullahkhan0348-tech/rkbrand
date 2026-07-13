@extends('frontend/master')

@section('index')
    <section>

<div class="container mt-4">
    <!-- Category Title -->
    <div class="text-center mb-4">
        <h2 class="bg-info text-light py-2 rounded">Products in {{ $category->name }}</h2>

        <p class="text-muted">Explore all latest {{ strtoupper($category->name) }} products 
            from RK Brand.</p>
    </div>

    <!-- Product Grid -->
    <div class="row">
        @if($products->count() > 0)
            @foreach($products as $product)
                <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="position-relative">
                            <img src="{{ url('public/admin/product', $product->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}"
                                 style="height: 260px; object-fit: cover;">
                            
                            <!-- Hover Buttons -->
                            <div class="position-absolute top-0 end-3 m-2">
                                <a class="btn btn-sm btn-info" href="{{ url('fronted/shop_detail', $product->id) }}"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-sm btn-danger" href="{{ url('fronted/add_to_wish', $product->id) }}"><i class="fa fa-heart"></i></a>
                                <a class="btn btn-sm btn-primary" href="{{ url('fronted/comment', $product->id) }}"><i class="fa fa-comment"></i></a>
                            </div>
                        </div>
                        <div class="card-body text-center mt-4">
                            <h5 class="card-title mb-1">{{ $product->name }}</h5>
                            <p class="mb-1 text-secondary">Color: {{ $product->color }}</p>
                            <p class="mb-1"><b>Price:</b> ${{ $product->price }}</p>
                            @if($product->discount)
                                <p class="text-success mb-1"><b>Discount:</b> ${{ $product->discount }}</p>
                            @endif
                            <a href="#" class="btn btn-sm btn-outline-info mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center">
                <div class="alert alert-warning mt-4">
                    No products found in this category.
                </div>
            </div>
        @endif
    </div>
</div>
 </section>
@endsection
