@extends('app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="auth-card shadow-lg">
                <!-- Role Selection Tabs -->
                <div class="role-tabs mb-4">
                    <div class="nav nav-pills" id="roleTab">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#student">
                            <i class="fas fa-user-graduate me-2"></i>Student
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#teacher">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Teacher
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#company">
                            <i class="fas fa-building me-2"></i>Company
                        </button>
                        @if($adminCount < 3)
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#admin">
                            <i class="fas fa-user-shield me-2"></i>Admin
                        </button>
                        @endif
                    </div>
                </div>

                <div class="tab-content">
                    <!-- Student Form -->
                    <div class="tab-pane fade show active" id="student">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <input type="hidden" name="role" value="student">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="first_name" required>
                                        <label>First Name *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="last_name" required>
                                        <label>Last Name *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" name="email" required>
                                        <label>Email *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" name="phone" required>
                                        <label>Phone Number *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="gender" required>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <label>Gender *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" name="password" required>
                                        <label>Password *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" name="password_confirmation" required>
                                        <label>Confirm Password *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        <i class="fas fa-user-plus me-2"></i>Register Student
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Teacher Form -->
                    <div class="tab-pane fade" id="teacher">
                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="role" value="teacher">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="first_name" required>
                                        <label>First Name *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="last_name" required>
                                        <label>Last Name *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" name="email" required>
                                        <label>Email *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" name="phone" required>
                                        <label>Phone Number *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="gender" required>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <label>Gender *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="address" required></textarea>
                                        <label>Full Address *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="qualification" required>
                                            <option value="bachelor">Bachelor's Degree</option>
                                            <option value="master">Master's Degree</option>
                                            <option value="phd">PhD</option>
                                        </select>
                                        <label>Highest Qualification *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="nic_number" required>
                                        <label>NIC Number *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label>NIC Front Image *</label>
                                    <input type="file" class="form-control" name="nic_front" accept="image/*" required>
                                </div>

                                <div class="col-md-6">
                                    <label>NIC Back Image *</label>
                                    <input type="file" class="form-control" name="nic_back" accept="image/*" required>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" name="password" required>
                                        <label>Password *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" name="password_confirmation" required>
                                        <label>Confirm Password *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>Register Teacher
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Company Form -->
                    <div class="tab-pane fade" id="company">
                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="role" value="organization">

                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="company_name" required>
                                        <label>Company Name *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="url" class="form-control" name="website" required>
                                        <label>Website URL *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="representative_role" required>
                                            <option value="ceo">CEO</option>
                                            <option value="hr">HR Manager</option>
                                            <option value="employee">Employee</option>
                                        </select>
                                        <label>Your Role *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="first_name" required>
                                        <label>First Name *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="last_name" required>
                                        <label>Last Name *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" name="email" required>
                                        <label>Email *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" name="phone" required>
                                        <label>Phone Number *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="address" required></textarea>
                                        <label>Company Address *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="nic_number" required>
                                        <label>CNIC Number *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="gender" required>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <label>Gender *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label>CNIC Front Image *</label>
                                    <input type="file" class="form-control" name="cnic_front" accept="image/*" required>
                                </div>

                                <div class="col-md-6">
                                    <label>CNIC Back Image *</label>
                                    <input type="file" class="form-control" name="cnic_back" accept="image/*" required>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" name="password" required>
                                        <label>Password *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control" name="password_confirmation" required>
                                        <label>Confirm Password *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        <i class="fas fa-building me-2"></i>Register Company
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Admin Form -->
                    <!-- Admin Form -->
@if($adminCount < 3)
<div class="tab-pane fade" id="admin">
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="hidden" name="role" value="admin">

        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="first_name" required>
                    <label>First Name *</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control" name="last_name" required>
                    <label>Last Name *</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="email" class="form-control" name="email" required>
                    <label>Email *</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="tel" class="form-control" name="phone" required>
                    <label>Phone Number *</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <select class="form-select" name="gender" required>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                    <label>Gender *</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="password" class="form-control" name="password" required>
                    <label>Password *</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="password" class="form-control" name="password_confirmation" required>
                    <label>Confirm Password *</label>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100 py-3">
                    <i class="fas fa-user-shield me-2"></i>Create Admin Account
                </button>
            </div>
        </div>
    </form>
</div>
@endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.auth-card {
    border-radius: 1rem;
    padding: 2rem;
    background: white;
}

.role-tabs .nav-pills {
    gap: 0.5rem;
}

.role-tabs .nav-link {
    border-radius: 0.5rem;
    padding: 1rem;
    color: #495057;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}

.role-tabs .nav-link.active {
    background: #6a1b9a;
    color: white;
    border-color: #6a1b9a;
}

.form-floating {
    margin-bottom: 1rem;
}

.form-floating label {
    padding-left: 1.5rem;
}

.form-control:focus {
    border-color: #6a1b9a;
    box-shadow: 0 0 0 0.25rem rgba(106, 27, 154, 0.25);
}

.btn-primary {
    background: #6a1b9a;
    border: none;
    padding: 1rem;
    font-size: 1.1rem;
}

.btn-primary:hover {
    background: #4a148c;
}

@media (max-width: 768px) {
    .auth-card {
        padding: 1.5rem;
    }

    .role-tabs .nav-link {
        width: 100%;
        text-align: center;
    }

    .role-tabs .nav-pills {
        flex-direction: column;
    }
}
</style>
@endsection
