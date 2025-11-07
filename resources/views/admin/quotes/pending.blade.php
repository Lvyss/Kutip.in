@extends('layouts.admin')

@section('title', 'Pending Quotes - Admin')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Pending Quotes</h1>
            <p class="text-gray-600">Review and approve quotes submitted by users</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.quotes.approved') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Approved Quotes
            </a>
            <a href="{{ route('admin.quotes.rejected') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Rejected Quotes
            </a>
        </div>
    </div>
</div>

@if($quotes->count() > 0)
<!-- Bulk Actions -->
<form action="{{ route('admin.quotes.bulk-action') }}" method="POST" id="bulkForm">
    @csrf
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <select name="action" class="border border-gray-300 rounded px-3 py-2">
                        <option value="">Bulk Actions</option>
                        <option value="approve">Approve Selected</option>
                        <option value="reject">Reject Selected</option>
                        <option value="delete">Delete Selected</option>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Apply
                    </button>
                </div>
                <span class="text-sm text-gray-600">{{ $quotes->total() }} pending quotes</span>
            </div>
        </div>
    </div>
</form>

<!-- Quotes List -->
<div class="bg-white rounded-lg shadow">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <input type="checkbox" id="selectAll" class="rounded">
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quote</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($quotes as $quote)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" name="quote_ids[]" value="{{ $quote->id }}" class="quote-checkbox rounded" form="bulkForm">
                    </td>
                    <td class="px-6 py-4">
                        <div class="max-w-md">
                            <p class="text-sm font-medium text-gray-900 mb-1">"{{ Str::limit($quote->content, 100) }}"</p>
                            @if($quote->explanation)
                            <p class="text-xs text-gray-600">Note: {{ $quote->explanation }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $quote->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $quote->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $quote->source->title }}</div>
                        <div class="text-xs text-gray-500 capitalize">{{ $quote->source->type }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                            {{ $quote->category->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $quote->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <!-- Form Approve -->
                            <form action="{{ route('admin.quotes.approve', $quote) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 px-3 py-1 rounded text-sm">
                                    <i class="fas fa-check mr-1"></i>Approve
                                </button>
                            </form>

                            <!-- Form Reject -->
                            <form action="{{ route('admin.quotes.reject', $quote) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded text-sm">
                                    <i class="fas fa-times mr-1"></i>Reject
                                </button>
                            </form>
                            
                            <a href="{{ route('admin.quotes.edit', $quote) }}" class="text-blue-600 hover:text-blue-900 px-3 py-1 rounded text-sm border border-blue-200 hover:bg-blue-50">
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $quotes->links() }}
    </div>
</div>
@else
<div class="bg-white rounded-lg shadow text-center py-12">
    <i class="fas fa-check-circle text-green-400 text-5xl mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Pending Quotes</h3>
    <p class="text-gray-500">All quotes have been reviewed. Great job!</p>
</div>
@endif

@push('scripts')
<script>
    // Select All functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.quote-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Bulk form validation
    document.getElementById('bulkForm').addEventListener('submit', function(e) {
        const actionSelect = this.querySelector('select[name="action"]');
        const action = actionSelect ? actionSelect.value : '';
        const checkedBoxes = document.querySelectorAll('.quote-checkbox:checked');
        
        if (!action) {
            e.preventDefault();
            alert('Please select a bulk action');
            return;
        }
        
        if (checkedBoxes.length === 0) {
            e.preventDefault();
            alert('Please select at least one quote');
            return;
        }
        
        if (!confirm(`Are you sure you want to ${action} ${checkedBoxes.length} quote(s)?`)) {
            e.preventDefault();
        }
    });
</script>
@endpush
@endsection