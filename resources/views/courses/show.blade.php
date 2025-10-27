@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            {{<div class="card mb-4"> }}
                {{ @if($course->videos->count() > 0) }}
                    <div class="card-body">
                        <video controls width="100%">
                            <source src="{{ $course->firstVideo()->url }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                @else
                    <div class="card-body">
                        <p class="text-muted">No videos available for this course yet</p>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-body">
                    <h2>{{ $course->title }}</h2>
                    <div class="rating mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $course->rating ? 'text-warning' : 'text-secondary' }}"></i>
                        @endfor
                    </div>
                    <p>{{ $course->description }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4">Course Content</h4>
                    <div class="list-group">
                        @foreach($course->videos as $video)
                        <a href="{{ route('video.show', $video) }}"
                           class="list-group-item list-group-item-action {{ $loop->first ? 'active' : '' }}
                                  {{ !auth()->check() || !auth()->user()->hasPurchased($course) ? 'disabled' : '' }}">
                            {{ $video->title }}
                            @if(!$loop->first && (!auth()->check() || !auth()->user()->hasPurchased($course)))
                                <i class="fas fa-lock float-right"></i>
                            @endif
                        </a>
                        @endforeach
                    </div>

                    @if(!auth()->check() || !auth()->user()->hasPurchased($course))
                    <div class="mt-4">
                        <h4 class="text-danger">${{ number_format($course->price, 2) }}</h4>
                        <a href="{{ route('checkout', $course->id) }}" class="btn btn-primary btn-block">
                            Enroll Now (${{ number_format($course->price, 2) }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
