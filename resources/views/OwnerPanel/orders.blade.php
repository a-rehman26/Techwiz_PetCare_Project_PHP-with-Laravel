@extends('OwnerPanel.layouts.app')

@section('title', 'Dashboard')
@section('main')
<main class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">List of Orders</h2>
        <table class="min-w-full table-auto text-sm md:text-base">
            <thead>
                <tr class="bg-teal-100 text-left text-gray-700">
                    <th class="px-4 py-2">S#</th>
                    <th class="px-4 py-2">Products</th>
                    <th class="px-4 py-2">Order Amount</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @php $sno = 1 @endphp
                @foreach ($orders as $order)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $sno }}</td>
                    <td class="px-4 py-2">
                        @foreach ($order->items as $item)
                        <img src="{{ asset($item->product->image) }}" alt="" class="img-fluid" style="width: 40px">
                        {{ $item->product->name.',' }}
                        @endforeach
                    </td>
                    <td class="px-4 py-2">{{ $order->totalamount }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">{{ $item->status }}</span>
                    </td>
                    
                </tr>
                @php $sno++ @endphp
                @endforeach
            </tbody>
        </table>
    </div>

</main>
@endsection