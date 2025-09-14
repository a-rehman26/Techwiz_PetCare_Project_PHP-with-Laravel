@extends('AdminPanel.layouts.app')

@section('title', 'Contact Page')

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

    <div class="card p-4 mt-4">
        <h5>Update Product</h5>
        @if ($errors->any())
            <div class="alert alert-danger" id="error">
                @foreach ($errors->all() as $error)
                    <ul>
                        <li>{{ $error }}</li>
                    </ul>
                @endforeach
            </div>
        @endif
        <form action="{{ url('/admin/edit-products', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Product Name -->
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <option value="Food" {{ $product->category == 'Food' ? 'selected' : '' }}>Food</option>
                    <option value="Toys" {{ $product->category == 'Toys' ? 'selected' : '' }}>Toys</option>
                    <option value="Accessories" {{ $product->category == 'Accessories' ? 'selected' : '' }}>Accessories
                    </option>
                    <option value="Medicine" {{ $product->category == 'Medicine' ? 'selected' : '' }}>Medicine</option>
                </select>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" step="0.01" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required>{{ $product->description }}</textarea>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <div class="d-flex">
                    <input type="file" name="image" class="form-control">
                    <img src="{{ asset($product->image) }}" alt="" class="img-fluid" style="width: 80px">
                </div>
            </div>

            <!-- Stock Quantity -->
            <div class="mb-3">
                <label class="form-label">Stock Quantity</label>
                <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock }}" required>
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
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