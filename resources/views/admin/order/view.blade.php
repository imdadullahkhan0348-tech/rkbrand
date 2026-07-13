@extends('admin/inc/master')
@section('content')
            <main>
                
                <div class="row">

                <div class="col-sm-9 offset-2 col-lg-9 mt-2">
                  <div class="card">
                      <div class="card-body">

<h2>Order #{{ $order->id }}</h2><button onclick="window.print()" class="btn btn-primary mt-3">🖨️ Print Order</button>


<hr>

<h4>Customer: {{ $order->name }}</h4>
<p>Email: {{ $order->email }}</p>
<p>Address: {{ $order->address }}</p>
<p>Total: <b>${{ $order->total }}</b></p>

<form action="{{ url('admin/order/update', $order->id) }}" method="POST">
    @csrf
    <div class="form-group mt-3">
        <label>Update Status</label>
        <select name="status" class="form-control w-25">
            <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>Processing</option>
            <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success mt-2">Update</button>
</form>

<hr>

<h4>Order Items</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Discount</th>
            <th>Size</th>
        </tr>
    </thead>
    <tbody>
        @foreach($details as $d)
        <tr>
            <td>{{ $d->name }}</td>
            <td>${{ $d->price }}</td>
            <td>{{ $d->discount }}</td>
            <td>{{ $d->size }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

  </div>
                </div>
            </main>


@endsection
