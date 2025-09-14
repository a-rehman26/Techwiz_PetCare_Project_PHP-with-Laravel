@extends('Shelter.layouts.app')

@section('title', 'Care Logs')

@if(session("success"))
    <div id="msg" class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-300" role="alert" style="top: 100px; right: 2px">
        {{ session("success") }}
    </div>
@endif

@if(session("reject"))
    <div id="msg" class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-red-50 border border-red-300" role="alert"" style="top: 100px; right: 2px">
        {{ session("reject") }}
    </div>
@endif
@section('main')
    <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-gray-50 space-y-6">

        <div class="bg-white shadow rounded-lg p-6 border-t-4 border-orange-500">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Add Logs of Your Pets For Better Health</h2>
            @foreach ($errors->all() as $error)
                <ul>
                    <li class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-red-50 border border-red-300" role="alert">{{ $error }}</li>
                </ul>
            @endforeach
            <form action="{{ url('/shelter/addlogs') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-gray-600 mb-1">Select Your Pet</label>
                    <select name="petid" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <option value="">--No Choose--</option>
                        @foreach ($pets as $pet)
                            <option value="{{ $pet->id }}">{{ $pet->name.' ('.$pet->species.')' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Activity Type</label>
                    <select name="activity_type" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        <option value="">--No Choose--</option>
                        <option value="Feeding">Feeding</option>`
                        <option value="Grooming">Grooming</option>`
                        <option value="Medical">Medical</option>`
                        <option value="Exercise">Exercise</option>`
                        <option value="Other">Other</option>`
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Details</label>
                    <textarea name="details" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Details"></textarea>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Date</label>
                    <input type="date" name="date" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Time</label>
                    <input type="time" name="time" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Staff Name</label>
                    <input type="text" name="staff_name" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-teal-500"
                        placeholder="Staff Name">
                </div>
                <div class="col-span-2">
                    <button
                        class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-2 rounded-lg shadow mt-2 w-full sm:w-auto">Register
                        Logs</button>
                </div>
            </form>
        </div>
    </main>
@endsection