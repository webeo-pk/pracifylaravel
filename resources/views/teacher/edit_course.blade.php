@extends('teacher.dashboard')

@section('content')
<div class="container">
    <h2>Edit Course</h2>
    <form action="{{ route('teacher.updateCourse', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Course Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $course->title }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Course Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required>{{ $course->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Course Price (in USD)</label>
            <input type="number" class="form-control" id="price" name="price" value="{{ $course->price }}" step="0.01" required>
        </div>
        <div class="mb-3">
            <label for="thumbnail" class="form-label">Course Thumbnail</label>
            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
            @if ($course->thumbnail)
                <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="Course Thumbnail" class="img-thumbnail mt-2" style="max-width: 200px;">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Update Course</button>
    </form>
</div>
@endsection
