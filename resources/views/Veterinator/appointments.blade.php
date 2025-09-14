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
            <h2>Upcoming Appointments</h2>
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
                                <div class="d-flex justify-content-evenly">
                                    <form action="{{ url('/veterinator/status',$appt->id) }}" method="POST">
                                        @csrf
                                        <select name="status" class="form-select">
                                            <option value="">--Select--</option>
                                            <option value="pending">Pending</option>
                                            <option value="confirmed">Confirmed</option>
                                            <option value="reschedule">Reschedule</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                        <input type="submit" value="Update" class="btn">
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @php $sno++ @endphp
                    @endforeach
                </tbody>
            </table>
        </div>

    </main>
@endsection