<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Assets List - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <div class="mb-6">
      <h2 class="text-3xl font-bold text-gray-800 text-center font-poppins mb-4">Assets List</h2>
      <div class="flex justify-center">
        @can('create', App\Models\Asset::class)
          <a href="{{ route('assets.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Add Asset
          </a>
        @endcan
      </div>
    </div>

    @if(session('success'))
      <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
      </div>
    @endif

    <!-- Assets Table -->
    <div class="bg-white p-4 md:p-6 rounded-lg shadow-md overflow-x-auto">
      <table class="w-full table-auto min-w-full md:min-w-0">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Name</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Type</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium hidden sm:table-cell">Department</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium hidden md:table-cell">Specifications</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium hidden lg:table-cell">Assigned User</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Status</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($assets as $asset)
          <tr class="border-b">
            <td class="px-2 md:px-4 py-2 text-sm">{{ $asset->name }}</td>
            <td class="px-2 md:px-4 py-2 text-sm">{{ $asset->type }}</td>
            <td class="px-2 md:px-4 py-2 text-sm hidden sm:table-cell">{{ $asset->department ?: 'N/A' }}</td>
            <td class="px-2 md:px-4 py-2 text-sm hidden md:table-cell">
              <div class="space-y-1">
                @if($asset->cpu)
                  <div><strong>CPU:</strong> {{ $asset->cpu }}</div>
                @endif
                @if($asset->ram)
                  <div><strong>RAM:</strong> {{ $asset->ram }}</div>
                @endif
                @if($asset->storage)
                  <div><strong>Storage:</strong> {{ $asset->storage }}</div>
                @endif
                @if($asset->gpu)
                  <div><strong>GPU:</strong> {{ $asset->gpu }}</div>
                @endif
                @if(!$asset->cpu && !$asset->ram && !$asset->storage && !$asset->gpu)
                  N/A
                @endif
              </div>
            </td>
            <td class="px-2 md:px-4 py-2 text-sm hidden lg:table-cell">{{ $asset->user ? $asset->user->name : 'Unassigned' }}</td>
            <td class="px-2 md:px-4 py-2">
              <span class="px-2 py-1 rounded text-sm {{ $asset->status === 'active' ? 'bg-green-100 text-green-800' : ($asset->status === 'maintenance' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                {{ ucfirst($asset->status) }}
              </span>
            </td>
            <td class="px-2 md:px-4 py-2">
              @can('update', $asset)
                <div class="flex space-x-2">
                  <a href="{{ route('assets.edit', $asset) }}" class="p-2 rounded hover:bg-gray-100 transition-colors duration-200" title="Edit Asset">
                    <svg class="h-5 w-5 text-indigo-800 hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                  </a>
                  @can('delete', $asset)
                    <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this asset?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-2 rounded hover:bg-gray-100 transition-colors duration-200" title="Delete Asset">
                        <svg class="h-5 w-5 text-red-600 hover:text-red-800 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                      </button>
                    </form>
                  @endcan
                </div>
              @else
                <span class="text-gray-500 text-sm">View Only</span>
              @endcan
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="px-2 md:px-4 py-4 text-center text-gray-500 text-sm">No assets found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Footer -->
  @livewire('footer')

</body>
</html>