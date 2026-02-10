@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2>Navigation Menus</h2>
    </div>
    <div class="col-md-6 text-md-end">
        <!-- Button -->
<a class="btn btn-success btn-sm" href="{{ route('navigation.create')}}">
    <i class="fa fa-plus"></i>
</a>


    </div>
</div>

<table class="table table-bordered nowrap navigationmenuList">
    <thead>
    <tr>
        <th>No</th>
        <th>Menu Name</th>
        <th>Menu Route/Url</th>
        <th>Roles</th>
        <th>Status</th>
        <th width="280px" class="nowrap">Action</th>
    </tr>
    </thead>
    <tbody>

    </tbody>

</table>

<script>
    const navigationmenuUrl = "{{ route('navigation.index')}}";
    $(document).on('click', '.delete-btn', function(event) {
            event.preventDefault();
            const url = $(this).attr('href');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    window.location.href = url;
                }
            });
        });
</script>
@endsection
<script src="{{ asset('admin/assets/js/jquery.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
