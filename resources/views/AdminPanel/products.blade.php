@extends('AdminPanel.layouts.app')

@section('title', 'Product Page')

@section('main')
    @if(session("success"))
        <div id="msg" class="alert alert-success position-absolute" style="top: 100px; right: 2px">
            {{ session("success") }}
        </div>
    @endif

    @if(session("reject"))
        <div id="msg" class="alert alert-danger position-absolute" style="top: 100px; right: 2px">
            {{ session("reject") }}
        </div>
    @endif

    <div class="container my-3">
        <div class="d-flex justify-content-end">
            <a href="{{ url('/admin/addproducts') }}" class="btn btn-outline-success">
                <i class="fa-solid fa-plus"></i> Add Product
            </a>
        </div>
        <table class="table table-dark table-hovered my-5">
            <thead>
                <tr>
                    <th>S#</th>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Stock</th>
                    <th>Created Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            @php $sno = 1 @endphp
            @foreach ($products as $product)
                <tr>
                    <td>{{ $sno }}</td>
                    <td> <img src="{{ asset($product->image) }}" alt="Product Image" style="height:50px"> </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->created_at }}</td>
                    <td>
                        <div class="d-flex justify-content-evenly">
                            <a href="{{ url('/admin/find-products', $product->id) }}" class="text-primary">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="{{ url('/admin/delete-products', $product->id) }}" class="text-danger">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @php $sno++ @endphp
            @endforeach
        </table>
    </div>
    <script>
        setTimeout(function () {
            $("#msg").fadeOut("slow")
        }, 3000)
        setTimeout(function () {
            $("#error").fadeOut("slow")
        }, 60000)
    </script>
@endsection