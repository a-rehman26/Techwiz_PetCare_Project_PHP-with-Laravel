@extends('veterinator.layouts.app')

@section('title', 'Appointments')
@section('main')

    <main class="main-content">
        <div class="dashboard-header">
            <h1>Welcome,
                @if (session("veterinatorname"))
                    {{ session("veterinatorname") }}
                @endif
            </h1>
            <div class="user-info">
                <span>Veterinarian</span>
                <img src="https://via.placeholder.com/45" alt="Profile">
            </div>
        </div>

        <div class="table-wrapper">
            <h2>Confimed Appointments</h2>
            <table>
                <thead>
                    <tr>
                        <th>S#</th>
                        <th>Pet Name</th>
                        <th>Owner</th>
                        <th>Time</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sno = 1 @endphp
                    @foreach ($appointments as $appt)
                        <tr>
                            <td>{{ $sno }}</td>
                            <td>{{ $appt->pet->name }}</td>
                            <td>{{ $appt->owner->name }}</td>
                            <td>{{ $appt->appointment_time }}</td>
                            <td>{{ $appt->notes }}</td>
                            <td>
                                {{ $appt->status }}
                            </td>
                            <td>
                                <a href="{{ url('/veterinator/report/' . $appt->pet->name . '/' . $appt->id) }}" class="btn">Make
                                    Report</a>
                            </td>
                        </tr>
                        @php $sno++ @endphp
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>
@endsection
<script>
    setTimeout(function () {
        $("#msg").fadeOut("slow")
    }, 3000)
    setTimeout(function () {
        $("#error").fadeOut("slow")
    }, 60000)
</script>