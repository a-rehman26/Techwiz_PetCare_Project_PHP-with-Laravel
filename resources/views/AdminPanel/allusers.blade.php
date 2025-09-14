@extends('AdminPanel.layouts.app')

@section('title', 'Users Page')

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

    <div class="container my-3">
        <h2 class="text-center">List of All Users</h2>
        <table class="table table-dark table-hovered my-5">
            <thead>
                <tr>
                    <th>S#</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Role</th>
                </tr>
            </thead>
            @php $sno = 1 @endphp
            @foreach ($users as $user)
                <tr>
                    <td>{{ $sno }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->contact }}</td>
                    <td>{{ $user->address }}</td>
                    <td>{{ $user->role }}</td>
                </tr>
                @php $sno++ @endphp
            @endforeach
        </table>
    </div>
    <script>
        setTimeout(function () {
            $("#msg").fadeOut("slow")
        }, 3000)
        setTimeout(function () {
            $("#error").fadeOut("slow")
        }, 60000)
    </script>
@endsection