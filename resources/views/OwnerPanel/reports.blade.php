@extends('OwnerPanel.layouts.app')

@section('title', 'Dashboard')
@section('main')
<main class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">List of Reports</h2>
        <table class="min-w-full table-auto text-sm md:text-base">
            <thead>
                <tr class="bg-teal-100 text-left text-gray-700">
                    <th class="px-4 py-2">S#</th>
                    <th class="px-4 py-2">Pet Name</th>
                    <th class="px-4 py-2">Symptoms</th>
                    <th class="px-4 py-2">Past Treatments</th>
                    <th class="px-4 py-2">Lab Results</th>
                    <th class="px-4 py-2">Prescriptions</th>
                    <th class="px-4 py-2">Diagnosis</th>
                    <th class="px-4 py-2">Follow Ups</th>
                    <th class="px-4 py-2">Appointment Time</th>
                    <th class="px-4 py-2">Report Date</th>
                </tr>
            </thead>
            <tbody>
                @php $sno = 1 @endphp
                @foreach ($reports as $report)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $sno }}</td>
                    <td class="px-4 py-2">{{ $report->appointment->pet->name.' ('.$report->appointment->pet->species.')' }}</td>
                    <td class="px-4 py-2">{{ $report->symptoms }}</td>
                    <td class="px-4 py-2">{{ $report->past_treatments }}</td>
                    <td class="px-4 py-2">{{ $report->lab_results }}</td>
                    <td class="px-4 py-2">{{ $report->prescriptions }}</td>
                    <td class="px-4 py-2">{{ $report->diagnosis }}</td>
                    <td class="px-4 py-2">{{ $report->follow_up }}</td>
                    <td class="px-4 py-2">{{ $report->appointment->appointment_time }}</td>
                    <td class="px-4 py-2">{{ $report->created_at }}</td>
                </tr>
                @php $sno++ @endphp
                @endforeach
                </tr>
            </tbody>
        </table>
    </div>

</main>
@endsection