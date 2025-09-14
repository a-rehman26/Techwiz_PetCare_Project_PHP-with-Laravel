@extends('OwnerPanel.layouts.app')

@section('title', 'Dashboard')
@section('main')
<main class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">List of Appoinments</h2>
        <table class="min-w-full table-auto text-sm md:text-base">
            <thead>
                <tr class="bg-teal-100 text-left text-gray-700">
                    <th class="px-4 py-2">S#</th>
                    <th class="px-4 py-2">Pet Name</th>
                    <th class="px-4 py-2">Vet Name</th>
                    <th class="px-4 py-2">Time</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @php $sno = 1 @endphp
                @foreach ($appointments as $appt)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $sno }}</td>
                    <td class="px-4 py-2">{{ $appt->pet->name.' ('.$appt->pet->species.')' }}</td>
                    <td class="px-4 py-2">{{ $appt->vet->name }}</td>
                    <td class="px-4 py-2">{{ $appt->appointment_time }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">{{ $appt->status }}</span>
                    </td>
                </tr>
                @php $sno++ @endphp
                @endforeach
            </tbody>
        </table>
    </div>

</main>
@endsection