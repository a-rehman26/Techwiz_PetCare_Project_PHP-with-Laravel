@extends('Layouts.app')

@section('title', 'Products Page')

<style>
    .single-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all .3s ease-in-out;
    }

    .single-card:hover {
        transform: translateY(-5px);
    }

    .card-img img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .card-caption {
        padding: 20px;
    }

    .card-caption h4 a {
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .card-caption p {
        color: #777;
        margin: 15px 0;
    }

    .card-caption .btn {
        background: #ff6565;
        color: #fff;
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 14px;
        transition: 0.3s;
    }

    .card-caption .btn:hover {
        background: #e64e4e;
    }
</style>

@section('main')
    <main>
        <!-- Hero Area Start -->
        <div class="slider-area2 slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center pt-50">
                            <h2>Search Products</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hero Area End -->

        <div class="container my-5">
            <div class="d-flex justify-content-end mb-5">
                <form action="{{ url('/search/products') }}" method="POST">
                    @csrf
                    <div class="d-flex">
                        <input type="search" name="search" class="form-control p-4" placeholder="Search...">
                        <input type="submit" value="Search" class="btn ml-2">
                    </div>
                </form>
            </div>
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="single-card text-center mb-30">
                            <div class="card-img">
                                <img src="{{ asset($product->image) }}" alt="Pet Product">
                            </div>
                            <div class="card-caption">
                                <h4><a href="#">{{ $product->name }}</a></h4>
                                <p>{{ $product->description }}</p>
                                <p>Category: {{ $product->category }}</p>
                                <h5><a href="#">${{ number_format($product->price, 2) }}</a></h5>
                                <a href="{{ url('/addtocart', $product->id) }}" class="btn">Buy Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </main>
@endsection