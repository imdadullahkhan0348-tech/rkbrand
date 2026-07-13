@extends('admin/inc/master')
@section('content')
            <main>
               
                <div class="row">
                  <div class="col-sm-3">
                     @include('admin/inc/sidbar')
                  </div>

                <div class="col-sm-9 col-lg-9 mt-2">
                  <div class="card">
                      <div class="card-body">
<h2 class="mb-3">All Orders</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->name }}</td>
            <td>${{ $order->total }}</td>
            <td>
                <span class="badge text-light bg-info">{{ $order->status }}</span>
            </td>
            <td>{{ $order->created_at }}</td>
            <td>
                <a href="{{ url('admin/order/view', $order->id) }}" class="btn btn-primary btn-sm">View</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
  </div>
                </div>
            </main>

@endsection
