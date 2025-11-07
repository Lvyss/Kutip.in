<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Quote - Kutip.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800">Kutip.in</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('explore') }}" class="text-gray-600 hover:text-gray-900">Explore</a>
                    <a href="{{ route('profile.show') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold">Submit New Quote</h1>
                <p class="text-gray-600">Share your favorite quote with the community</p>
            </div>
            
            <div class="p-6">
                <form action="{{ route('quotes.store') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- Quote Content -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                Quote Content *
                            </label>
                            <textarea name="content" id="content" rows="4" required
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="Enter the quote text...">{{ old('content') }}</textarea>
                            @error('content')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Source Selection -->
                        <div>
                            <label for="source_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Source *
                            </label>
                            <select name="source_id" id="source_id" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select Source</option>
                                @foreach(\App\Models\Source::all() as $source)
                                    <option value="{{ $source->id }}" {{ old('source_id') == $source->id ? 'selected' : '' }}>
                                        {{ $source->title }} ({{ ucfirst($source->type) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('source_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Can't find the source? 
                                <a href="#" class="text-blue-600 hover:text-blue-800">Request new source</a>
                            </p>
                        </div>

                        <!-- Category Selection -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Category *
                            </label>
                            <select name="category_id" id="category_id" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select Category</option>
                                @foreach(\App\Models\Category::all() as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Explanation (Optional) -->
                        <div>
                            <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">
                                Your Thoughts (Optional)
                            </label>
                            <textarea name="explanation" id="explanation" rows="3"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="Why is this quote meaningful to you?">{{ old('explanation') }}</textarea>
                            @error('explanation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('explore') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Submit Quote
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Guidelines -->
        <div class="bg-blue-50 rounded-lg p-6 mt-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">Submission Guidelines</h3>
            <ul class="text-blue-700 space-y-2">
                <li>• Quotes must be accurate and properly attributed</li>
                <li>• Ensure the source is correctly selected</li>
                <li>• All quotes will be reviewed by moderators before publication</li>
                <li>• Avoid submitting duplicate quotes</li>
                <li>• Keep explanations respectful and meaningful</li>
            </ul>
        </div>
    </div>
</body>
</html>