@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
                <i class="bi bi-collection-fill text-primary-500 me-2"></i>
                Course Materials
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm sm:text-base">
                Browse and download academic materials for your courses
            </p>
        </div>
        <a href="{{ route('documents.create') }}" class="btn-primary inline-flex sm:self-start">
            <i class="bi bi-cloud-upload-fill"></i>
            <span>Upload New</span>
        </a>
    </div>

    <!-- Search and Filter Card -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('documents.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-1">
                        <label for="search" class="sr-only">Search documents</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   id="search"
                                   name="search" 
                                   class="input-field pl-10" 
                                   placeholder="Search by title or course code..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Filter -->
                    <div>
                        <label for="course_code" class="sr-only">Filter by course code</label>
                        <select name="course_code" id="course_code" class="select-field">
                            <option value="">All Course Codes</option>
                            @foreach($courseCodes as $code)
                                <option value="{{ $code }}" {{ request('course_code') == $code ? 'selected' : '' }}>
                                    {{ $code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div>
                        <div class="flex gap-2">
                            <button type="submit" class="btn-primary flex-1">
                                <i class="bi bi-funnel-fill"></i>
                                Filter
                            </button>
                            @if(request('search') || request('course_code'))
                                <a href="{{ route('documents.index') }}" class="btn-ghost px-3">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Documents List -->
    @if($documents->count() > 0)
        <div class="space-y-3">
            @foreach($documents as $document)
                <div class="card-hover animate-slide-up" style="animation-delay: {{ $loop->index * 0.05 }}s">
                    <div class="p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            <!-- File Icon -->
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="bi {{ $document->icon }} text-2xl sm:text-3xl"></i>
                                </div>
                            </div>

                            <!-- Document Info -->
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white truncate" title="{{ $document->title }}">
                                    {{ $document->title }}
                                </h3>
                                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                    <span class="badge-primary">
                                        <i class="bi bi-bookmark-fill"></i>
                                        {{ $document->course_code }}
                                    </span>
                                    @if($document->description)
                                        <span class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate max-w-[200px] sm:max-w-[300px]" title="{{ $document->description }}">
                                            <i class="bi bi-chat-dots me-1"></i>
                                            {{ $document->description }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- File Details -->
                            <div class="flex sm:flex-col items-center sm:items-end gap-3 sm:gap-1 flex-shrink-0">
                                <div class="flex items-center gap-3 sm:gap-4">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                        <i class="bi bi-file-earmark"></i>
                                        {{ strtoupper($document->file_type) }}
                                    </span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                        <i class="bi bi-hdd"></i>
                                        {{ $document->formatted_size }}
                                    </span>
                                </div>
                                <span class="text-xs text-gray-400 dark:text-gray-500 flex items-center gap-1">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $document->created_at->format('M d, Y') }}
                                </span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('documents.download', $document->id) }}" 
                                   class="btn-success px-3 py-1.5 text-xs sm:text-sm">
                                    <i class="bi bi-download"></i>
                                    <span class="hidden sm:inline">Download</span>
                                </a>
                                <button type="button" 
                                        class="btn-danger px-3 py-1.5 text-xs sm:text-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal{{ $document->id }}">
                                    <i class="bi bi-trash3"></i>
                                    <span class="hidden sm:inline">Delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal{{ $document->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="p-6">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="bi bi-exclamation-triangle-fill text-red-600 dark:text-red-400 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h5 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                                            Confirm Delete
                                        </h5>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            Are you sure you want to delete 
                                            <strong class="text-gray-900 dark:text-white">"{{ $document->title }}"</strong>?
                                        </p>
                                        <p class="text-xs text-red-500 dark:text-red-400 mt-2 flex items-center gap-1">
                                            <i class="bi bi-info-circle"></i>
                                            This action cannot be undone. The file will be permanently removed.
                                        </p>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-3 mt-6">
                                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg"></i>
                                        Cancel
                                    </button>
                                    <form action="{{ route('documents.destroy', $document->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">
                                            <i class="bi bi-trash3"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $documents->withQueryString()->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="card">
            <div class="empty-state">
                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-2xl flex items-center justify-center mb-6">
                    <i class="bi bi-folder2-open text-4xl text-gray-400 dark:text-gray-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No Documents Found</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md">
                    @if(request('search') || request('course_code'))
                        No documents match your search criteria. Try different keywords or clear filters.
                    @else
                        There are no course materials uploaded yet. Be the first to upload!
                    @endif
                </p>
                @if(!request('search') && !request('course_code'))
                    <a href="{{ route('documents.create') }}" class="btn-primary">
                        <i class="bi bi-cloud-upload-fill"></i>
                        Upload First Document
                    </a>
                @else
                    <a href="{{ route('documents.index') }}" class="btn-outline">
                        <i class="bi bi-arrow-left"></i>
                        Clear Filters
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endpush