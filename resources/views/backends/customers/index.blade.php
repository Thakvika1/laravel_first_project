@extends('templates.master')
@section('title')
    Customers
@endsection


@section('content')
    @include('backends.customers.create')
    @if ($customer)
        @include('backends.customers.edit')
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">Customer</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col"></div>
                <div class="col-1 text-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        Create
                    </button>
                </div>
            </div>

            <table class="table table-boarder table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $cus)
                        <tr>
                            <td>{{ $cus->id }}</td>
                            <td>{{ $cus->customer_type_name }}</td>
                            <td>{{ $cus->full_name }}</td>
                            <td>{{ $cus->email }}</td>
                            <td>{{ $cus->phone }}</td>
                            <td>{{ $cus->address }}</td>
                            <td>
                                <a href="{{ route('customer.index') }}?id={{ $cus->id }}"
                                    class="btn btn-sm btn-success">Edit</a>
                                <a href="{{ route('customer.delete', $cus->id) }}" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="my-3">
                {{ $customers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
