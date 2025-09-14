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
        <h2 class="text-center">List of All Orders</h2>
        <table class="table table-dark table-hovered my-5">
            <thead>
                <tr>
                    <th>S#</th>
                    <th>Owner Name</th>
                    <th>Order Amount</th>
                    <th>Order Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            @php $sno = 1 @endphp
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $sno }}</td>
                    <td>{{ $order->owner->name }}</td>
                    <td>{{ $order->totalamount }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->created_at }}</td>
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