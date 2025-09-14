@extends('Shelter.layouts.app')

@section('title', 'Profile Page')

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

    <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-gray-50 space-y-6">
        <div class="bg-white shadow rounded-lg p-6 border-t-4 border-orange-500">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Profile Updation</h2>
            @if ($errors->any())
                <div class="alert alert-danger" id="error">
                    @foreach ($errors->all() as $error)
                        <ul>
                            <li>{{ $error }}</li>
                        </ul>
                    @endforeach
                </div>
            @endif
            <form class="grid grid-cols-1 md:grid-cols-2 gap-4" action="{{ url('/shelter/editprofile', $shelter?->id ?? '') }}" method="POST">
                @csrf
                <div>
                    <label class="block text-gray-600 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ $shelter?->name ?? '' }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" value="{{ $shelter?->email ?? '' }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ $data?->contact_person ?? '' }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ $data?->phone ?? '' }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Contact Number</label>
                    <input type="text" name="contact" value="{{ $shelter?->contact ?? '' }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Address</label>
                    <input type="text" name="address" value="{{ $shelter?->address ?? '' }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div class="col-span-2">
                    <button
                        class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-2 rounded-lg shadow mt-2 w-full sm:w-auto">Save
                        Changes</button>
                </div>
            </form>
        </div>
    </main>

@endsection