@extends('layouts.user')

@section('title', 'Contribution Submission - Kutipin')

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <header class="mb-12 text-center">
            <h1 class="text-4xl font-serif font-bold text-gray-900 tracking-tight">
                Contribution Submission (Review) 📝
            </h1>
            <p class="mt-3 text-xl text-gray-600 font-light">
                The content you submit will go through an Admin review process before it can be published.
            </p>
        </header>

<div class="mb-10">
    <nav class="flex justify-center space-x-6 sm:space-x-10" aria-label="Tabs">
        {{-- GANTI BUTTON JADI <a> TAG --}}
        <a href="?tab=quote"
           class="tab-button group inline-flex items-center py-3 px-4 text-sm font-medium transition duration-150 ease-in-out border-b-2 border-transparent hover:border-gray-300"
           data-tab="quote">
            <i class="fas fa-quote-right mr-3 text-lg transition duration-150 ease-in-out text-gray-500 group-hover:text-gray-700"></i>
            <span class="text-gray-500 group-hover:text-gray-700">Request Quote</span>
        </a>
        
        <a href="?tab=source"
           class="tab-button group inline-flex items-center py-3 px-4 text-sm font-medium transition duration-150 ease-in-out border-b-2 border-transparent hover:border-gray-300"
           data-tab="source">
            <i class="fas fa-book mr-3 text-lg transition duration-150 ease-in-out text-gray-500 group-hover:text-gray-700"></i>
            <span class="text-gray-500 group-hover:text-gray-700">Request Source</span>
        </a>
        
        <a href="?tab=category"
           class="tab-button group inline-flex items-center py-3 px-4 text-sm font-medium transition duration-150 ease-in-out border-b-2 border-transparent hover:border-gray-300"
           data-tab="category">
            <i class="fas fa-tag mr-3 text-lg transition duration-150 ease-in-out text-gray-500 group-hover:text-gray-700"></i>
            <span class="text-gray-500 group-hover:text-gray-700">Request Category</span>
        </a>
    </nav>
</div>

        <div id="quote-tab" class="tab-content">
            <div class="bg-white rounded-xl shadow-lg p-8 sm:p-10 border border-gray-100">
                <form method="POST" action="{{ route('user.submit.quote') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-8">
                        <label for="quote_text" class="block text-lg font-semibold text-gray-800 mb-3">
                            Quote Text <span class="text-red-500">*</span>
                        </label>
                        <textarea name="quote_text" id="quote_text" rows="5"
                            class="w-full px-5 py-4 border border-gray-300 rounded-lg placeholder-gray-400 text-lg focus:ring-[#a2916d] focus:border-[#a2916d] transition duration-150 ease-in-out"
                            placeholder="Write the inspiring quote here..." required>{{ old('quote_text') }}</textarea>
                        @error('quote_text')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8 p-6 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="block text-lg font-semibold text-gray-800 mb-4">
                            Quote Source <span class="text-red-500">*</span>
                        </label>

                        <div class="space-y-5">
                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="radio" id="existing_source" name="new_source" value="false" checked
                                        class="focus:ring-[#a2916d] h-4 w-4 text-[#a2916d] border-gray-300"
                                        onchange="toggleSourceFields()">
                                </div>
                                <div class="ml-3 text-sm w-full">
                                    <label for="existing_source" class="font-medium text-gray-700 block mb-2">Select
                                        existing source</label>
                                    <select name="source_id"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white shadow-sm disabled:bg-gray-100"
                                        id="source_select">
                                        <option value="">-- Select a source --</option>
                                        @foreach ($approved_sources as $source)
                                            <option value="{{ $source->id }}"
                                                {{ old('source_id') == $source->id ? 'selected' : '' }}>
                                                {{ $source->title }} ({{ ucfirst($source->type) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('source_id')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="radio" id="new_source" name="new_source" value="true"
                                        class="focus:ring-[#a2916d] h-4 w-4 text-[#a2916d] border-gray-300"
                                        onchange="toggleSourceFields()" {{ old('new_source') == 'true' ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm w-full">
                                    <label for="new_source" class="font-medium text-gray-700">Request New Source</label>

                                    <div id="new_source_fields" class="mt-4 space-y-4 hidden">
                                        <div>
                                            <input type="text" name="new_source_title"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg placeholder-gray-400"
                                                placeholder="Source Title (e.g., The Alchemist)"
                                                value="{{ old('new_source_title') }}">
                                            @error('new_source_title')
                                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <select name="new_source_type"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white">
                                                <option value="">Select Source Type</option>
                                                <option value="book"
                                                    {{ old('new_source_type') == 'book' ? 'selected' : '' }}>Book</option>
                                                <option value="movie"
                                                    {{ old('new_source_type') == 'movie' ? 'selected' : '' }}>Movie
                                                </option>
                                                <option value="series"
                                                    {{ old('new_source_type') == 'series' ? 'selected' : '' }}>Series
                                                </option>
                                                <option value="anime"
                                                    {{ old('new_source_type') == 'anime' ? 'selected' : '' }}>Anime
                                                </option>
                                                <option value="figure"
                                                    {{ old('new_source_type') == 'figure' ? 'selected' : '' }}>
                                                    Figure</option>
                                                <option value="game"
                                                    {{ old('new_source_type') == 'game' ? 'selected' : '' }}>Game</option>
                                            </select>
                                            @error('new_source_type')
                                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image
                                                (Optional)</label>
                                            <input type="file" name="new_source_cover"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[**#f9f8f5**] file:text-[#a2916d] hover:file:bg-[**#efebe3**]"
                                                accept="image/jpeg,image/png,image/jpg,image/gif">
                                            <p class="mt-1 text-xs text-gray-500">Max 2MB. Format: JPG, PNG, GIF</p>
                                        </div>
                                        <div>
                                            <textarea name="new_source_description" rows="2"
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg placeholder-gray-400"
                                                placeholder="Brief description of the source (optional)">{{ old('new_source_description') }}</textarea>
                                            @error('new_source_description')
                                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('new_source')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-10 p-6 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="block text-lg font-semibold text-gray-800 mb-4">
                            Category <span class="text-red-500">*</span>
                        </label>

                        <div class="space-y-5">
                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="radio" id="existing_category" name="new_category" value="false"
                                        checked class="focus:ring-[#a2916d] h-4 w-4 text-[#a2916d] border-gray-300"
                                        onchange="toggleCategoryFields()">
                                </div>
                                <div class="ml-3 text-sm w-full">
                                    <label for="existing_category" class="font-medium text-gray-700 block mb-2">Select
                                        existing category</label>

                                    <select name="category_id"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white shadow-sm disabled:bg-gray-100"
                                        id="category_select">
                                        <option value="">-- Select a category --</option>
                                        @foreach ($approved_categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="radio" id="new_category" name="new_category" value="true"
                                        class="focus:ring-[#a2916d] h-4 w-4 text-[#a2916d] border-gray-300"
                                        onchange="toggleCategoryFields()"
                                        {{ old('new_category') == 'true' ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm w-full">
                                    <label for="new_category" class="font-medium text-gray-700">Request New
                                        Category</label>

                                    <div id="new_category_fields" class="mt-4 hidden">
                                        <input type="text" name="new_category_name"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg placeholder-gray-400"
                                            placeholder="Category Name (e.g., Life Philosophy)"
                                            value="{{ old('new_category_name') }}">
                                        @error('new_category_name')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('new_category')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6 p-4 text-center bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 rounded-md">
                        <p class="text-sm font-medium">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            After submission, your content will enter the **Admin Review** queue before it can be published.
                        </p>
                    </div>

                    <div class="flex justify-center pt-4">
                        <button type="submit"
                            class="w-full sm:w-auto px-10 py-4 text-lg font-semibold bg-[#a2916d] text-white rounded-xl shadow-lg hover:bg-[**#8c7c5b**] focus:outline-none focus:ring-4 focus:ring-[#a2916d] focus:ring-opacity-50 transition duration-200 ease-in-out">
                            <i class="fas fa-file-upload mr-3"></i>Request Quote
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="source-tab" class="tab-content hidden">
            <div class="bg-white rounded-xl shadow-lg p-8 sm:p-10 border border-gray-100">
                <form method="POST" action="{{ route('user.submit.source') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-lg font-semibold text-gray-800 mb-2">
                                Source Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg placeholder-gray-400"
                                placeholder="e.g., The Little Prince, Elon Musk" required>
                            @error('title')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="type" class="block text-lg font-semibold text-gray-800 mb-2">
                                Source Type <span class="text-red-500">*</span>
                            </label>
                            <select name="type" id="type"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white" required>
                                <option value="">-- Select Type --</option>
                                <option value="book" {{ old('type') == 'book' ? 'selected' : '' }}>Book</option>
                                <option value="movie" {{ old('type') == 'movie' ? 'selected' : '' }}>Movie</option>
                                <option value="series" {{ old('type') == 'series' ? 'selected' : '' }}>Series</option>
                                <option value="anime" {{ old('type') == 'anime' ? 'selected' : '' }}>Anime</option>
                                <option value="figure" {{ old('type') == 'figure' ? 'selected' : '' }}>Figure
                                </option>
                                <option value="game" {{ old('type') == 'game' ? 'selected' : '' }}>Game</option>
                            </select>
                            @error('type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-lg font-semibold text-gray-800 mb-2">
                                Description (Optional)
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg placeholder-gray-400"
                                placeholder="Brief description of this source">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cover" class="block text-lg font-semibold text-gray-800 mb-2">
                                Cover Image (Optional)
                            </label>
                            <input type="file" name="cover" id="cover"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[**#f9f8f5**] file:text-[#a2916d] hover:file:bg-[**#efebe3**]"
                                accept="image/jpeg,image/png,image/jpg,image/gif">
                            <p class="mt-1 text-xs text-gray-500">Max 2MB. Format: JPG, PNG, GIF</p>
                            @error('cover')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="my-6 p-4 text-center bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 rounded-md">
                        <p class="text-sm font-medium">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            After submission, this source request will enter the **Admin Review** queue.
                        </p>
                    </div>

                    <div class="flex justify-center pt-4">
                        <button type="submit"
                            class="w-full sm:w-auto px-10 py-4 text-lg font-semibold bg-[#a2916d] text-white rounded-xl shadow-lg hover:bg-[**#8c7c5b**] focus:outline-none focus:ring-4 focus:ring-[#a2916d] focus:ring-opacity-50 transition duration-200 ease-in-out">
                            <i class="fas fa-file-upload mr-3"></i>Request New Source
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="category-tab" class="tab-content hidden">
            <div class="bg-white rounded-xl shadow-lg p-8 sm:p-10 border border-gray-100">
                <form method="POST" action="{{ route('user.submit.category') }}">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="category_name" class="block text-lg font-semibold text-gray-800 mb-2">
                                Category Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="category_name" value="{{ old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg placeholder-gray-400"
                                placeholder="e.g., Wisdom, Motivation, Love" required>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">Note: Category names must be unique and represent a
                                universal theme.</p>
                        </div>

                        <div
                            class="mb-6 p-4 text-center bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 rounded-md">
                            <p class="text-sm font-medium">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                After submission, this category request will enter the **Admin Review** queue.
                            </p>
                        </div>

                        <div class="flex justify-center pt-4">
                            <button type="submit"
                                class="w-full sm:w-auto px-10 py-4 text-lg font-semibold bg-[#a2916d] text-white rounded-xl shadow-lg hover:bg-[**#8c7c5b**] focus:outline-none focus:ring-4 focus:ring-[#a2916d] focus:ring-opacity-50 transition duration-200 ease-in-out">
                                <i class="fas fa-file-upload mr-3"></i>Request New Category
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
<script>
    // Tab functionality - UPDATED FOR <a> TAGS
    function activateTab(tabName) {
        // Update tab buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            const isActive = btn.getAttribute('href')?.includes(`tab=${tabName}`);
            
            if (isActive) {
                // Active state
                btn.classList.add('border-[#a2916d]');
                btn.classList.remove('border-transparent', 'hover:border-gray-300');
                
                const span = btn.querySelector('span');
                const icon = btn.querySelector('i');
                
                if (span) {
                    span.classList.add('text-[#a2916d]', 'border-[#a2916d]');
                    span.classList.remove('text-gray-500', 'group-hover:text-gray-700');
                }
                
                if (icon) {
                    icon.classList.add('text-[#a2916d]');
                    icon.classList.remove('text-gray-500', 'group-hover:text-gray-700');
                }
            } else {
                // Inactive state
                btn.classList.remove('border-[#a2916d]');
                btn.classList.add('border-transparent', 'hover:border-gray-300');
                
                const span = btn.querySelector('span');
                const icon = btn.querySelector('i');
                
                if (span) {
                    span.classList.remove('text-[#a2916d]', 'border-[#a2916d]');
                    span.classList.add('text-gray-500', 'group-hover:text-gray-700');
                }
                
                if (icon) {
                    icon.classList.remove('text-[#a2916d]');
                    icon.classList.add('text-gray-500', 'group-hover:text-gray-700');
                }
            }
        });

        // Show/hide content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        const tabContent = document.getElementById(tabName + '-tab');
        if (tabContent) {
            tabContent.classList.remove('hidden');
        }
    }

    // Toggle source fields with correct logic
    function toggleSourceFields() {
        const newSourceRadio = document.getElementById('new_source');
        const newSourceFields = document.getElementById('new_source_fields');
        const sourceSelect = document.getElementById('source_select');

        const isNewSource = newSourceRadio.checked;

        // Show/hide fields
        if (isNewSource) {
            newSourceFields.classList.remove('hidden');
            // Disable select existing source
            sourceSelect.disabled = true;
            sourceSelect.removeAttribute('required');

            // Set required on new fields
            const newSourceTitle = document.querySelector('input[name="new_source_title"]');
            const newSourceType = document.querySelector('select[name="new_source_type"]');
            if (newSourceTitle) newSourceTitle.setAttribute('required', 'required');
            if (newSourceType) newSourceType.setAttribute('required', 'required');

            // Clear existing select value
            sourceSelect.value = '';
        } else {
            newSourceFields.classList.add('hidden');
            // Enable select existing source
            sourceSelect.disabled = false;
            sourceSelect.setAttribute('required', 'required');

            // Remove required from new fields
            const newSourceTitle = document.querySelector('input[name="new_source_title"]');
            const newSourceType = document.querySelector('select[name="new_source_type"]');
            if (newSourceTitle) newSourceTitle.removeAttribute('required');
            if (newSourceType) newSourceType.removeAttribute('required');

            // Clear new fields
            const newFields = newSourceFields.querySelectorAll('input:not([type="radio"]), select, textarea');
            newFields.forEach(field => {
                // Only reset text input, select, and textarea
                if (field.type !== 'file' && field.name !== 'new_source') {
                    field.value = '';
                }
            });
        }
    }

    // Toggle category fields with correct logic
    function toggleCategoryFields() {
        const newCategoryRadio = document.getElementById('new_category');
        const newCategoryFields = document.getElementById('new_category_fields');
        const categorySelect = document.getElementById('category_select');

        const isNewCategory = newCategoryRadio.checked;

        // Show/hide fields
        if (isNewCategory) {
            newCategoryFields.classList.remove('hidden');
            // Disable select existing category
            categorySelect.disabled = true;
            categorySelect.removeAttribute('required');

            // Set required on new field
            const newCategoryName = document.querySelector('input[name="new_category_name"]');
            if (newCategoryName) newCategoryName.setAttribute('required', 'required');

            // Clear existing select value
            categorySelect.value = '';
        } else {
            newCategoryFields.classList.add('hidden');
            // Enable select existing category
            categorySelect.disabled = false;
            categorySelect.setAttribute('required', 'required');

            // Remove required from new field
            const newCategoryName = document.querySelector('input[name="new_category_name"]');
            if (newCategoryName) newCategoryName.removeAttribute('required');

            // Clear new field
            const newCategoryNameInput = document.querySelector('input[name="new_category_name"]');
            if (newCategoryNameInput) {
                newCategoryNameInput.value = '';
            }
        }
    }

    // Initialize form state
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize form toggles
        toggleSourceFields();
        toggleCategoryFields();

        // Get active tab from URL
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab') || 'quote';
        const errorTab = urlParams.get('error_tab');
        
        // Activate the correct tab
        activateTab(tabParam);

        // If there's old data for new_source/new_category, toggle fields accordingly
        @if (old('new_source') == 'true')
            document.getElementById('new_source').checked = true;
            toggleSourceFields();
        @endif

        @if (old('new_category') == 'true')
            document.getElementById('new_category').checked = true;
            toggleCategoryFields();
        @endif

        // Auto-select source chosen from parameter (IF ANY)
        @if (isset($prefilled_source_id) && $prefilled_source_id)
            const sourceSelect = document.getElementById('source_select');
            if (sourceSelect) {
                // Make sure to use existing source
                document.getElementById('existing_source').checked = true;
                toggleSourceFields();

                // Set the source_id value
                setTimeout(() => {
                    sourceSelect.value = {{ $prefilled_source_id }};
                }, 100);
            }
        @endif

        // Prevent default link behavior and handle tab switching
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const url = new URL(this.href);
                const tabName = url.searchParams.get('tab') || 'quote';
                
                // Update URL without page reload
                history.pushState({}, '', `?tab=${tabName}`);
                
                // Activate tab
                activateTab(tabName);
                
                // Reset forms when switching tabs
                if (tabName !== 'quote') {
                    const quoteForm = document.querySelector('#quote-tab form');
                    if (quoteForm) {
                        quoteForm.reset();
                        document.getElementById('existing_source').checked = true;
                        document.getElementById('existing_category').checked = true;
                        toggleSourceFields();
                        toggleCategoryFields();
                    }
                }

                if (tabName !== 'source') {
                    const sourceForm = document.querySelector('#source-tab form');
                    if (sourceForm) sourceForm.reset();
                }

                if (tabName !== 'category') {
                    const categoryForm = document.querySelector('#category-tab form');
                    if (categoryForm) categoryForm.reset();
                }
            });
        });

        // Handle browser back/forward buttons
        window.addEventListener('popstate', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tabParam = urlParams.get('tab') || 'quote';
            activateTab(tabParam);
        });
    });

    // Prevent form reset on tab click (optional - bisa dihapus jika tidak perlu)
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', function(e) {
            // Comment bagian reset jika mau data tetap tersimpan saat pindah tab
            /*
            const url = new URL(this.href);
            const tabName = url.searchParams.get('tab') || 'quote';
            
            if (tabName !== 'quote') {
                const quoteForm = document.querySelector('#quote-tab form');
                if (quoteForm) {
                    quoteForm.reset();
                    document.getElementById('existing_source').checked = true;
                    document.getElementById('existing_category').checked = true;
                    toggleSourceFields();
                    toggleCategoryFields();
                }
            }

            if (tabName !== 'source') {
                const sourceForm = document.querySelector('#source-tab form');
                if (sourceForm) sourceForm.reset();
            }

            if (tabName !== 'category') {
                const categoryForm = document.querySelector('#category-tab form');
                if (categoryForm) categoryForm.reset();
            }
            */
        });
    });
</script>
    @endpush
@endsection
