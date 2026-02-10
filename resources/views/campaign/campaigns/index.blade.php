@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2>Campaign</h2>
    </div>
    <div class="col-md-6 text-md-end">
        <a class="btn btn-success btn-sm" href="{{ route('campaign.create')}}">
            <i class="fa fa-plus"></i>
        </a>
    </div>
</div>


<table class="table table-bordered nowrap campaignList">
    <thead>
    <tr>
        <th>No</th>
        <th>Campaign Name</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th width="280px" class="nowrap">Action</th>
    </tr>
    </thead>
    <tbody>

    </tbody>

</table>

@endsection
<script src="{{ asset('admin/assets/js/jquery.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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
    const campaignUrl = "{{ route('campaign.list') }}";
</script>
