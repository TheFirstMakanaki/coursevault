@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="animate-fade-in">
    <!-- Hero Section -->
    <div class="text-center py-12 sm:py-20">
        <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
            <i class="bi bi-journal-bookmark-fill text-white text-3xl"></i>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 dark:text-white mb-4">
            Course Material Hub
        </h1>
        <p class="text-lg sm:text-xl text-gray-500 dark:text-gray-400 max-w-2xl mx-auto mb-8">
            Your one-stop platform for accessing and sharing academic course materials. 
            Upload, browse, and download documents for your courses.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('documents.index') }}" class="btn-primary text-base px-8 py-3">
                <i class="bi bi-collection-fill"></i>
                Browse Materials
            </a>
            <a href="{{ route('documents.create') }}" class="btn-outline text-base px-8 py-3">
                <i class="bi bi-cloud-upload-fill"></i>
                Upload Documents
            </a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
        <div class="card-hover p-6 text-center">
            <div class="w-14 h-14 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-search text-2xl text-primary-600 dark:text-primary-400"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Easy Search</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Quickly find course materials by title or course code with our powerful search and filter system.
            </p>
        </div>

        <div class="card-hover p-6 text-center">
            <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-cloud-upload text-2xl text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Easy Upload</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Share your study materials with a simple drag-and-drop upload interface supporting multiple formats.
            </p>
        </div>

        <div class="card-hover p-6 text-center">
            <div class="w-14 h-14 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-download text-2xl text-amber-600 dark:text-amber-400"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Free Access</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Download any document instantly with no registration required. Knowledge should be freely accessible.
            </p>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="card mt-12">
        <div class="card-body sm:p-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-primary-600 dark:text-primary-400">{{ $documentsCount ?? '0' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Documents Uploaded</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $coursesCount ?? '0' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Course Codes</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-amber-600 dark:text-amber-400">Free</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Always Open Access</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection