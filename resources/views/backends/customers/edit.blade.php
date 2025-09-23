<h1>Hello Tiki</h1>

{{-- {{ DD($customer) }} --}}
{{-- {{ $customer->customer_type_id }}
{{ $customer->id }}
{{ $customer->full_name }}
{{ $customer->phone }}
{{ $customer->email }}
{{ $customer->address }} --}}

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('customer.update', $customer->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="customer_type_id">Customer Types</label>
                        <select name="customer_type_id" id="customer_type_id" class="form-select">
                            <option value="">Please Select</option>
                            @foreach ($customer_types as $cus_type)
                                <option value="{{ $cus_type->id }}"
                                    {{ $cus_type->id == $customer->customer_type_id ? 'selected' : '' }}>
                                    {{ $cus_type->name }}</option>
                            @endforeach

                        </select>
                    </div>
                    <input type="hidden" name="id" value="{{ $customer->id }}">
                    <div class="mb-3">
                        <label for="full_name">Full Name</label>
                        <input value="{{ $customer->full_name }}" type="text" class="form-control" id="full_name"
                            name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone">Phone</label>
                        <input value="{{ $customer->phone }}" type="text" class="form-control" id="phone"
                            name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input value="{{ $customer->email }}" type="text" class="form-control" id="email"
                            name="email">
                    </div>
                    <div class="mb-3">
                        <label for="address">Address</label>
                        <input value="{{ $customer->address }}" type="text" class="form-control" id="address"
                            name="address">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>


@push('js')
    <script>
        function showModal() {
            var myModal = new bootstrap.Modal(document.getElementById('editModal'))
            return myModal.show();
        }
        showModal();
    </script>
@endpush
