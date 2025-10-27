<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .navbar {
            background: #343a40;
            color: #fff;
            padding: 10px 20px;
        }
        .navbar-brand {
            font-weight: bold;
            color: #fff !important;
        }
        .course-card {
            margin-bottom: 20px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .course-card:hover {
            transform: translateY(-5px);
        }
        .course-thumbnail {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .course-details {
            padding: 15px;
        }
        .course-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .course-description {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
        }
        .course-price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #28a745;
        }
        .modal-content {
            border-radius: 10px;
        }
        .modal-body iframe {
            width: 100%;
            height: 400px;
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            {{-- <a class="navbar-brand" href="{{ route('home') }}">Course Platform</a> --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        {{-- <a class="nav-link" href="{{ route('home') }}">Home</a> --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home_courses') }}">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.mycourses') }}">My Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Course Grid -->
    <div class="container mt-5">
        <h2 class="mb-4">Available Courses</h2>
        <div class="row">
            @foreach($courses as $course)
                <div class="col-md-4">
                    <div class="course-card">
                        <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="course-thumbnail">
                        <div class="course-details">
                            <div class="course-title">{{ $course->title }}</div>
                            <div class="course-description">{{ Str::limit($course->description, 100) }}</div>
                            <div class="course-price">${{ $course->price }}</div>
                            <button class="btn btn-primary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#courseModal{{ $course->id }}">
                                View Course
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Course Modal -->
                <div class="modal fade" id="courseModal{{ $course->id }}" tabindex="-1" aria-labelledby="courseModalLabel{{ $course->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="courseModalLabel{{ $course->id }}">{{ $course->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Course Video Preview -->
                                @if ($course->videos)
                                    @php
                                        $videos = json_decode($course->videos);
                                        $firstVideo = $videos[0];
                                    @endphp
                                    <div class="ratio ratio-16x9 mb-4">
                                        <video controls class="rounded">
                                            <source src="{{ asset('storage/' . $firstVideo) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @else
                                    <div class="alert alert-info">No preview video available</div>
                                @endif

                                <!-- Course Description -->
                                <div class="course-description mb-4">
                                    <h6>About This Course</h6>
                                    <p>{{ $course->description }}</p>
                                </div>

                                <!-- Enrollment Section -->
                                <div class="enrollment-section">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0">Enrollment</h6>
                                        <span class="badge bg-success fs-6">${{ number_format($course->price, 2) }}</span>
                                    </div>

                                    @auth
                                        @if(auth()->user()->enrollments()->where('course_id', $course->id)->where('payment_status', 'completed')->exists())
                                            <a href="{{ route('home_courses', $course->id) }}" class="btn btn-success w-100">
                                                <i class="fas fa-play-circle me-2"></i> Continue Learning
                                            </a>
                                        @else
                                            <!-- New Stripe Checkout Button -->
                                            <a href="{{ route('checkout', $course->id) }}"
                                               class="btn btn-primary w-100 enroll-btn"
                                               id="enrollBtn{{ $course->id }}">
                                                <i class="fas fa-shopping-cart me-2"></i> Enroll Now
                                            </a>

                                            <!-- Loading State Script -->
                                            <script>
                                                document.getElementById('enrollBtn{{ $course->id }}').addEventListener('click', function(e) {
                                                    e.preventDefault();
                                                    const btn = this;
                                                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Processing...';
                                                    window.location.href = btn.href;
                                                });
                                            </script>
                                        @endif
                                    @else
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('register') }}" class="btn btn-success">
                                                <i class="fas fa-user-plus me-2"></i> Register to Enroll
                                            </a>
                                            <small class="text-muted text-center">Already have an account? <a href="{{ route('login') }}">Login</a></small>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
