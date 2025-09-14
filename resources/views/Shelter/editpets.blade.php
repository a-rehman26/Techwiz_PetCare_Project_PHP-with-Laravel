@extends('Shelter.layouts.app')

@section('title', 'Edit Pets')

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
@section('main')
    <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-gray-50 space-y-6">

        <div class="bg-white shadow rounded-lg p-6 border-t-4 border-orange-500">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Update Your Pets For Adoption</h2>
            @foreach ($errors->all() as $error)
                <ul>
                    <li>{{ $error }}</li>
                </ul>
            @endforeach
            <form action="{{ url('/shelter/editpets', $pet->id) }}" method="POST" enctype="multipart/form-data"
                class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-gray-600 mb-1">Pet Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        value="{{ $pet->name }}">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Pet Species</label>
                    <input type="text" name="species"
                        class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        value="{{ $pet->species }}">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Breed</label>
                    <input type="text" name="breed" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        value="{{ $pet->breed }}">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Age</label>
                    <input type="text" name="age" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        value="{{ $pet->age }}">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Gender</label>
                    <select name="gender" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <option value="">--No Choose--</option>
                        <option value="Male" {{ $pet->gender == 'Male' ? 'selected' : '' }}>Male</option>`
                        <option value="Female" {{ $pet->gender == 'Female' ? 'selected' : '' }}>Female</option>`
                        <option value="Other" {{ $pet->gender == 'Other' ? 'selected' : '' }}>Other</option>`
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <option value="">--No Choose--</option>
                        <option value="Available" {{ $pet->status == 'Available' ? 'selected' : '' }}>Available</option>`
                        <option value="Adopted" {{ $pet->status == 'Adopted' ? 'selected' : '' }}>Adopted</option>`
                        <option value="Pending" {{ $pet->status == 'Pending' ? 'selected' : '' }}>Pending</option>`
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Health Status</label>
                    <textarea name="health_status" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        >{{ $pet->health_status }}</textarea>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Description</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        >{{ $pet->description }}</textarea>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Pet Image</label>
                    <div class="flex justify-center">
                        <input type="file" name="image"
                            class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <img src="{{ asset($pet->image) }}" alt="No Image" class="img-fluid" style="width: 100px">
                    </div>
                </div>
                <div class="col-span-2">
                    <button
                        class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-2 rounded-lg shadow mt-2 w-full sm:w-auto">Register
                        Pet</button>
                </div>
            </form>
        </div>
    </main>
@endsection