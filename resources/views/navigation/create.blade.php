@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Create Navigation Menu</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary btn-sm mb-2" href="{{ route('navigation.index')}}"><i class="fa fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>
<div class="container">
<form action="{{ route('navigation.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="Title" class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title')}}">
        @error('title')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="Route" class="form-label">Route</label>
            <input type="text" name="route" class="form-control" value="{{ old('route')}}">
            @error('route')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="Url" class="form-label">URL</label>
            <input type="text" name="url" class="form-control" value="{{ old('url')}}">
            @error('url')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="Optional" class="form-label">Optional Url</label>
            <input type="text" name="other_url" class="form-control" value="{{ old('other_url')}}">
            @error('other_url')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="Roles" class="form-label">Roles</label>
            <select name="roles[]" id="roles" class="form-select select2" multiple>
                <option value="">--Select Role--</option>
                @foreach($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>
             @error('roles')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="ParentMenu" class="form-label">Parent Menu</label>
            <select name="parent_id" class="form-select">
                <option value="">None</option>
                @foreach($parents as $parent)
                <option value="{{ $parent->id }}">{{ $parent->title }}</option>
                @endforeach
            </select>
            @error('parent_id')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="status" class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" selected>Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        @error('is_active')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>
    <div class="text-center">
        <button class="btn btn-primary">Save Menu</button>
    </div>
</form>
</div>


@endsection
<!-- jQuery (required) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select roles",
            allowClear: true,
            width: '100%'
        });
    });
</script>
