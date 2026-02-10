@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Edit Navigation Menu</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary btn-sm mb-2" href="{{ route('navigation.index')}}"><i class="fa fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>
<div class="container">
    <form action="{{ route('navigation.update', $menu->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $menu->title }}">
                @error('title')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="Route" class="form-label">Route</label>
                <input type="text" name="route" class="form-control" value="{{ $menu->route }}">
                @error('route')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="url" class="form-label">URL</label>
                <input type="url" name="url" class="form-control" value="{{ $menu->url }}">
                @error('url')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="roles" class="form-label">Roles</label>
                <select name="roles[]" class="form-select select2" multiple>
                    @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ in_array($role->name, $selectedRoles) ? 'selected' : '' }}>
                          {{ $role->name }}
                    </option>
                    @endforeach
                </select>
                @error('roles')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="parent-menu" class="form-label">Parent Menu</label>
                <select name="parent_id" class="form-select">
                    <option value="">None</option>
                    @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" {{ $menu->parent_id == $parent->id ? 'selected' : '' }}>
                        {{ $parent->title }}
                    </option>
                    @endforeach
                </select>
                @error('parent_id')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label>Status</label>
                <select name="is_active" class="form-control">
                    <option value="1" {{ $menu->is_active ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$menu->is_active ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('parent_id')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
        </div>
        <div class="text-center">
            <button class="btn btn-success">Update Menu</button>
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
