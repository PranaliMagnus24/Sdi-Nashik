@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Permission Management</h2>
        </div>
        <div class="col-md-12 text-md-end mb-3">
        <a class="btn btn-success btn-sm" href="{{ route('permissions.create') }}">
            <i class="fa fa-plus"></i>
        </a>
    </div>
    </div>
</div>

 <table class="table table-bordered table-striped permissionList nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>

                  </table>

@endsection
<script src="{{ asset('admin/assets/js/jquery.min.js')}}"></script>
<script>
    const permissionUrl = "{{ route('permissions.list') }}";
</script>
