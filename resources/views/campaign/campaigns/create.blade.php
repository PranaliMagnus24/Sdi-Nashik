@extends('layouts.app')
@section('content')
<div class="row mb-3">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Add Campaign</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary btn-sm" href="{{ route('campaign.list') }}">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

<form action="{{ route('campaign.store') }}" method="POST">
    @csrf
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="campaignName" class="form-label">Campaign Name</label>
            <input type="text" name="campaign_name" class="form-control">
            @error('campaign_name')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="startDate" class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control">
            @error('start_date')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="endDate" class="form-lable">End Date</label>
            <input type="date" name="end_date" class="form-control">
            @error('end_date')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-12">
            <label for="message" class="form-label">Message</label>
            <textarea name="campaign_message" id="campaign_message" class="form-control"></textarea>
            @error('campaign_message')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
    </div>
    <div class="row mb-3">
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select">
            <option value="">Select Status</option>
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
</div>

    <div class="text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>

</form>


@endsection
