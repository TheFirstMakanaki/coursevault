@extends('layouts.app')

@section('title', 'Upload Document')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
            <i class="bi bi-cloud-upload-fill text-primary-500 me-2"></i>
            Upload Document
        </h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm sm:text-base">
            Share course materials with students by uploading files here
        </p>
    </div>

    <!-- Upload Form -->
    <div class="card">
        <div class="card-body sm:p-8">
            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Document Title -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="bi bi-bookmark me-1"></i>
                            Document Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               class="input-field @error('title') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title') }}" 
                               placeholder="e.g., Introduction to Algorithms - Chapter 1"
                               required>
                        @error('title')
                            <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Course Code -->
                    <div>
                        <label for="course_code" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="bi bi-book me-1"></i>
                            Course Code <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               class="input-field @error('course_code') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                               id="course_code" 
                               name="course_code" 
                               value="{{ old('course_code') }}" 
                               placeholder="e.g., CSE301, IFT302, MAT201"
                               required>
                        @error('course_code')
                            <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-500 flex items-center gap-1">
                            <i class="bi bi-info-circle"></i>
                            Enter the course code in uppercase (e.g., IFT302)
                        </p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="bi bi-chat-dots me-1"></i>
                            Description <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>
                        <textarea class="input-field @error('description') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="Brief description of the document content...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- File Upload -->
                    <div x-data="fileUpload()" x-init="init">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="bi bi-file-earmark me-1"></i>
                            Upload File <span class="text-red-500">*</span>
                        </label>
                        
                        <!-- Upload Area -->
                        <div @click="$refs.fileInput.click()"
                             @dragover.prevent="dragOver = true"
                             @dragleave.prevent="dragOver = false"
                             @drop.prevent="handleDrop($event)"
                             :class="{ 'upload-area-active': dragOver }"
                             class="upload-area"
                             x-show="!fileSelected"
                             role="button"
                             tabindex="0"
                             @keydown.enter="$refs.fileInput.click()"
                             @keydown.space.prevent="$refs.fileInput.click()"
                             aria-label="Click to upload or drag and drop a file">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900/30 rounded-2xl flex items-center justify-center">
                                    <i class="bi bi-cloud-arrow-up-fill text-3xl text-primary-500"></i>
                                </div>
                                <div>
                                    <p class="text-base font-semibold text-gray-700 dark:text-gray-300">
                                        Click to upload or drag and drop
                                    </p>
                                    <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">
                                        Supported formats: PDF, DOC, DOCX, PPT, PPTX, ZIP
                                    </p>
                                </div>
                                <p class="text-xs text-gray-400 dark:text-gray-500">
                                    Maximum file size: 10MB
                                </p>
                            </div>
                        </div>

                        <!-- File Info Card -->
                        <div x-show="fileSelected" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="p-4 bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-800 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-800 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-file-earmark-check-fill text-xl text-primary-600 dark:text-primary-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="fileName"></p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400" x-text="fileSize"></p>
                                </div>
                                <button @click="removeFile()" 
                                        type="button"
                                        class="p-1.5 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors"
                                        aria-label="Remove file">
                                    <i class="bi bi-x-lg text-sm text-gray-400 hover:text-red-500"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Hidden File Input -->
                        <input type="file" 
                               x-ref="fileInput"
                               class="hidden" 
                               id="file" 
                               name="file" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" 
                               @change="fileChosen($event)"
                               required>

                        @error('file')
                            <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Allowed File Types Info -->
                    <div class="flex flex-wrap gap-2">
                        <span class="badge-danger"><i class="bi bi-filetype-pdf"></i>PDF</span>
                        <span class="badge-primary"><i class="bi bi-filetype-doc"></i>DOC</span>
                        <span class="badge-primary"><i class="bi bi-filetype-docx"></i>DOCX</span>
                        <span class="badge-warning"><i class="bi bi-filetype-ppt"></i>PPT</span>
                        <span class="badge-warning"><i class="bi bi-filetype-pptx"></i>PPTX</span>
                        <span class="badge-secondary"><i class="bi bi-file-zip"></i>ZIP</span>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" class="btn-primary flex-1 py-3">
                            <i class="bi bi-cloud-upload-fill"></i>
                            Upload Document
                        </button>
                        <a href="{{ route('documents.index') }}" class="btn-ghost py-3 justify-center">
                            <i class="bi bi-arrow-left"></i>
                            Back to Home
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fileUpload() {
        return {
            fileSelected: false,
            dragOver: false,
            fileName: '',
            fileSize: '',
            
            init() {
                // Handle case where file was previously selected (e.g., after validation error)
                const fileInput = this.$refs.fileInput;
                if (fileInput.files && fileInput.files[0]) {
                    this.handleFile(fileInput.files[0]);
                }
            },

            fileChosen(event) {
                const file = event.target.files[0];
                if (file) {
                    this.handleFile(file);
                }
            },

            handleDrop(event) {
                this.dragOver = false;
                const file = event.dataTransfer.files[0];
                if (file) {
                    this.$refs.fileInput.files = event.dataTransfer.files;
                    this.handleFile(file);
                }
            },

            handleFile(file) {
                const validExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip'];
                const extension = file.name.split('.').pop().toLowerCase();
                const maxSize = 10 * 1024 * 1024; // 10MB

                if (!validExtensions.includes(extension)) {
                    alert('Invalid file type. Please upload PDF, DOC, DOCX, PPT, PPTX, or ZIP files only.');
                    this.$refs.fileInput.value = '';
                    return;
                }

                if (file.size > maxSize) {
                    alert('File is too large. Maximum file size is 10MB.');
                    this.$refs.fileInput.value = '';
                    return;
                }

                this.fileSelected = true;
                this.fileName = file.name;
                this.fileSize = this.formatSize(file.size);
            },

            removeFile() {
                this.fileSelected = false;
                this.fileName = '';
                this.fileSize = '';
                this.$refs.fileInput.value = '';
            },

            formatSize(bytes) {
                const units = ['B', 'KB', 'MB', 'GB'];
                let size = bytes;
                let unitIndex = 0;
                
                while (size >= 1024 && unitIndex < units.length - 1) {
                    size /= 1024;
                    unitIndex++;
                }
                
                return size.toFixed(2) + ' ' + units[unitIndex];
            }
        }
    }
</script>
@endpush