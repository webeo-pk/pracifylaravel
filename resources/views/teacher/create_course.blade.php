@extends('layouts.teacher')

@section('title', 'Create New Course')

@section('sidebar-links')
    @include('partials.sidebar-links')
@endsection

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Create New Course</h2>
        
        <form action="{{ route('teacher.storeCourse') }}" method="POST" enctype="multipart/form-data" id="course-form">
            @csrf

            <!-- Course Title -->
            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Course Title</label>
                <input type="text" id="title" name="title" 
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    required placeholder="Enter course title">
            </div>

            <!-- Course Description -->
            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    required placeholder="Describe your course..."></textarea>
            </div>

            <!-- Course Price -->
            <div class="mb-6">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Course Price (USD)</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                    <input type="number" id="price" name="price" step="0.01" min="0"
                        class="w-full pl-8 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required placeholder="0.00">
                </div>
            </div>

            <!-- Course Thumbnail -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Thumbnail</label>
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col w-full h-32 border-4 border-dashed hover:border-gray-300 hover:bg-gray-100">
                        <div class="flex flex-col items-center justify-center pt-7">
                            <svg class="w-12 h-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" 
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <p class="text-sm text-gray-500">Upload thumbnail image (max 2MB)</p>
                        </div>
                        <input type="file" name="thumbnail" class="opacity-0" 
                            accept="image/jpeg,image/png,image/jpg" required>
                    </label>
                </div>
            </div>

            <!-- Course Videos -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Videos</label>
                <div id="video-uploads">
                    <div class="video-upload mb-4">
                        <div class="flex gap-4">
                            <input type="file" name="videos[]" 
                                class="w-full px-4 py-2 border rounded-lg"
                                accept="video/mp4,video/webm,video/ogg" required>
                            <button type="button" class="add-video-btn px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Supported formats: MP4, WebM, Ogg (max 100MB each)</p>
            </div>

            <div class="mt-8">
                <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300">
                    Create Course
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const videoUploads = document.getElementById('video-uploads');
    
    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('add-video-btn')) {
            const newInput = document.createElement('div');
            newInput.className = 'video-upload mb-4';
            newInput.innerHTML = `
                <div class="flex gap-4">
                    <input type="file" name="videos[]" 
                        class="w-full px-4 py-2 border rounded-lg"
                        accept="video/mp4,video/webm,video/ogg">
                    <button type="button" class="remove-video-btn px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            videoUploads.appendChild(newInput);
        }
        
        if(e.target.classList.contains('remove-video-btn')) {
            e.target.closest('.video-upload').remove();
        }
    });
});
</script>

<style>
    input[type="file"]::file-selector-button {
        border: none;
        padding: 0.5rem 1rem;
        background-color: #e5e7eb;
        margin-right: 1rem;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    input[type="file"]::file-selector-button:hover {
        background-color: #d1d5db;
    }
</style>
@endsection