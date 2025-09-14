@extends('Shelter.layouts.app')

@section('title', 'Adopter Page')


@section('main')
    @if(session("success"))
        <div id="msg" class="absolute top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded"
            style="top: 100px; right: 2px">
            {{ session("success") }}
        </div>
    @endif

    @if(session("reject"))
        <div id="msg" class="absolute top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded"
            style="top: 100px; right: 2px">
            {{ session("reject") }}
        </div>
    @endif
    <section class="mt-10">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Recent Adopters</h2>
        <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-teal-100 text-left">
                        <th class="px-4 py-2">S#</th>
                        <th class="px-4 py-2">Adopter Name</th>
                        <th class="px-4 py-2">Adopter Email</th>
                        <th class="px-4 py-2">Adopter Phone</th>
                        <th class="px-4 py-2">message</th>
                        <th class="px-4 py-2">Inquiry Date</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sno = 1 @endphp
                    @foreach ($adopters as $adopter)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $sno }}</td>
                            <td class="px-4 py-2">{{ $adopter->adopter_name }}</td>
                            <td class="px-4 py-2">{{ $adopter->adopter_email }}</td>
                            <td class="px-4 py-2">{{ $adopter->adopter_phone }}</td>
                            <td class="px-4 py-2">{{ $adopter->message }}</td>
                            <td class="px-4 py-2">{{ $adopter->inquiry_date }}</td>
                            <td class="px-4 py-2">
                                <span
                                    class="px-2 py-1 text-xs rounded {{ $adopter->status == 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">{{ $adopter->status }}</span>
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ url('/shelter/approve', $adopter->id) }}">
                                    <button
                                        class="px-3 py-1 bg-teal-500 text-white rounded hover:bg-teal-600">Approved</button></a>
                                <a href="{{ url('/shelter/reject', $adopter->id) }}">
                                    <button
                                        class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Rejected</button></a>
                            </td>
                        </tr>
                        @php $sno++ @endphp
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <script>
        setTimeout(function () {
            $("#msg").fadeOut("slow")
        }, 3000)
        setTimeout(function () {
            $("#error").fadeOut("slow")
        }, 60000)
    </script>
@endsection