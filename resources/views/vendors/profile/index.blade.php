@extends('vendors.layouts.master')

@section('main-content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h4 class="m-0 font-weight-bold text-primary">My Profile</h4>
    </div>

    <div class="card-body">
        @include('backend.layouts.notification')

        <form action="{{ route('vendor.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>

            <div class="form-group">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control" value="{{ $user->mobile }}">
            </div>

            <div class="form-group">
                <label>Photo</label><br>
                @if($user->photo)
                    <img src="{{ asset($user->photo) }}" width="80" class="mb-2">
                @endif
                <input type="file" name="photo" class="form-control">
            </div>

            <button class="btn btn-success">Update Profile</button>
        </form>
    </div>
</div>
@endsection
