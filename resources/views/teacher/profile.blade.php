@extends('teacher.dashboard')

@section('content')
<div class="card">
    <div class="card-header">Profile Settings</div>
    <div class="card-body">
        <form action="{{ route('teacher.updateProfile') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <!-- Avatar Section -->
                <div class="col-md-4 text-center">
                    <label class="form-label">Profile Picture</label>
                    <div class="avatar-upload">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                 class="rounded-circle mb-2"
                                 style="width: 150px; height: 150px; object-fit: cover;">
                            <a href="#" class="d-block text-danger"
                               onclick="event.preventDefault(); document.getElementById('remove-avatar').submit();">
                                Remove Photo
                            </a>
                        @else
                            <div class="avatar-preview mb-3"
                                 style="width: 50px; height: 50px; border-radius: 50%;
                                        background: #eee; display: flex; align-items: center;
                                        justify-content: center;">
                                <i class="fas fa-user fa-3x text-muted"></i>
                            </div>
                        @endif
                        <input type="file" class="form-control" name="avatar">
                    </div>
                </div>

                <!-- Profile Info Section -->
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" name="first_name"
                               value="{{ old('first_name', auth()->user()->first_name) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" name="last_name"
                               value="{{ old('last_name', auth()->user()->last_name) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="{{ old('email', auth()->user()->email) }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </div>
        </form>

        <!-- Form to remove avatar -->
        <form id="remove-avatar" action="{{ route('teacher.updateProfile') }}" method="POST" class="d-none">
            @csrf
            <input type="hidden" name="remove_avatar" value="1">
        </form>
    </div>
</div>
@endsection
