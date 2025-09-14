@extends('Shelter.layouts.app')

@section('title', 'Care Logs')

@section('main')
    <main class="flex-1 overflow-y-auto p-6 bg-gray-50">

        <div class="flex justify-start mb-4">
            <a href="{{ url('/shelter/addlogs') }}">
                <button class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-lg shadow">
                    + Add Care Logs
                </button>
            </a>
        </div>

        <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Care Logs for Pet Good Health</h2>
            <table class="min-w-full table-auto text-sm md:text-base">
                <thead>
                    <tr class="bg-teal-100 text-left text-gray-700">
                        <th class="px-4 py-2">S#</th>
                        <th class="px-4 py-2">Pet Name</th>
                        <th class="px-4 py-2">Activity Type</th>
                        <th class="px-4 py-2">details</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Time</th>
                        <th class="px-4 py-2">Staff Name</th>
                        <th class="px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sno = 1 @endphp
                    @foreach ($pets as $pet)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $sno }}</td>
                            <td class="px-4 py-2">{{ $pet->adoption->name . ' (' . $pet->adoption->species . ')' }}</td>
                            <td class="px-4 py-2">{{ $pet->activity_type }}</td>
                            <td class="px-4 py-2">{{ $pet->details }}</td>
                            <td class="px-4 py-2">{{ $pet->date }}</td>
                            <td class="px-4 py-2">{{ $pet->time }}</td>
                            <td class="px-4 py-2">{{ $pet->staff_name }}</td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ url('/shelter/findlogs', $pet->id) }}">
                                    <button class="px-3 py-1 bg-teal-500 text-white rounded hover:bg-teal-600">Edit</button></a>
                                <a href="{{ url('/shelter/deletelogs', $pet->id) }}">
                                    <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</button></a>
                            </td>
                        </tr>
                        @php $sno++ @endphp
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
@endsection