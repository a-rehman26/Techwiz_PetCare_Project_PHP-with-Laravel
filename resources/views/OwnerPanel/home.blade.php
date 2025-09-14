@extends('OwnerPanel.layouts.app')

@section('title', 'Dashboard')
@section('main')

    <!-- Dashboard Content -->
    <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-orange-500 hover:border-teal-500 transition">
                <h3 class="text-lg font-semibold mb-3 text-gray-700">Total Pets</h3>
                <p class="text-3xl font-bold text-orange-600">{{ $totalpets }}</p>
                <p class="text-gray-500 mt-1">Active pets in the system</p>
            </div>

            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-teal-500 hover:border-orange-500 transition">
                <h3 class="text-lg font-semibold mb-3 text-gray-700">Appointments Today</h3>
                <p class="text-3xl font-bold text-teal-600">{{ $totalappointments }}</p>
                <p class="text-gray-500 mt-1">appointments</p>
            </div>

            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-orange-500 hover:border-teal-500 transition">
                <h3 class="text-lg font-semibold mb-3 text-gray-700">Product Orders</h3>
                <p class="text-3xl font-bold text-orange-600">{{ $totalorders }}</p>
                <p class="text-gray-500 mt-1">Product Orders for Pets</p>
            </div>

        </div>

        <!-- Recent Activities -->
        <section class="mt-10">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">List of Pets</h2>
            <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-teal-100 text-left">
                            <th class="px-4 py-2">S#</th>
                            <th class="px-4 py-2">Pet Image</th>
                            <th class="px-4 py-2">Pet Name</th>
                            <th class="px-4 py-2">Species</th>
                            <th class="px-4 py-2">Breed</th>
                            <th class="px-4 py-2">Age</th>
                            <th class="px-4 py-2">Gender</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sno = 1 @endphp
                        @foreach ($pets as $pet)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $sno }}</td>
                            <td class="px-4 py-2">
                                <img src="{{ asset($pet->image) }}" alt="Pet Image" class="img-fluid" style="height: 80px">
                            </td>
                            <td class="px-4 py-2">{{ $pet->name }}</td>
                            <td class="px-4 py-2">{{ $pet->species }}</td>
                            <td class="px-4 py-2">{{ $pet->breed }}</td>
                            <td class="px-4 py-2">{{ $pet->age }}</td>
                            <td class="px-4 py-2">{{ $pet->gender }}</td>
                        </tr>
                        @php $sno++ @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection