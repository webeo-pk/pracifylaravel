@extends('teacher.dashboard')

@section('content')
<div class="container">
    <h2>My Courses</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->description }}</td>
                    <td>${{ $course->price }}</td>
                    <td>{{ $course->status }}</td>
                    <td>
                        <a href="{{ route('teacher.editCourse', $course->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('teacher.deleteCourse', $course->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
