@extends('Shelter.layouts.app')

@section('title', 'Register Pets')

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
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Register Your Pets For Adoption</h2>
            @foreach ($errors->all() as $error)
                <ul>
                    <li>{{ $error }}</li>
                </ul>
            @endforeach
            <form action="{{ url('/shelter/addpets') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-gray-600 mb-1">Pet Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Pet Name">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Pet Species</label>
                    <input type="text" name="species" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Pet Species">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Breed</label>
                    <input type="text" name="breed" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Breed">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Age</label>
                    <input type="text" name="age" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Age">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Gender</label>
                    <select name="gender" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <option value="">--No Choose--</option>
                        <option value="Male">Male</option>`
                        <option value="Female">Female</option>`
                        <option value="Other">Other</option>`
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <option value="">--No Choose--</option>
                        <option value="Available">Available</option>`
                        <option value="Adopted">Adopted</option>`
                        <option value="Pending">Pending</option>`
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Health Status</label>
                    <textarea name="health_status" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Health Status"></textarea>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Description</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Description"></textarea>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Pet Image</label>
                    <input type="file" name="image" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Pet Image">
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