<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <div class="mb-6">
      <h2 class="text-3xl font-bold text-gray-800 text-center font-poppins mb-4">User Management</h2>
      <div class="flex justify-center">
        <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
          <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Add User
        </a>
      </div>
    </div>

    @if(session('success'))
      <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        {{ session('error') }}
      </div>
    @endif

    <!-- Users Table -->
    <div class="bg-white p-4 md:p-6 rounded-lg shadow-md overflow-x-auto">
      <table class="w-full table-auto min-w-full md:min-w-0">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Name</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Email</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Role</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium hidden md:table-cell">Created At</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
          <tr class="border-b">
            <td class="px-2 md:px-4 py-2 text-sm">{{ $user->name }}</td>
            <td class="px-2 md:px-4 py-2 text-sm">{{ $user->email }}</td>
            <td class="px-2 md:px-4 py-2">
              <span class="px-2 py-1 rounded text-sm
                @if($user->role === 'developer') bg-purple-100 text-purple-800
                @elseif($user->role === 'admin') bg-blue-100 text-blue-800
                @else bg-gray-100 text-gray-800
                @endif">
                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
              </span>
            </td>
            <td class="px-2 md:px-4 py-2 text-sm hidden md:table-cell">{{ $user->created_at->format('M d, Y') }}</td>
            <td class="px-2 md:px-4 py-2">
              <div class="flex space-x-2">
                <a href="{{ route('users.edit', $user) }}" class="p-2 rounded hover:bg-gray-100 transition-colors duration-200" title="Edit User">
                  <svg class="h-5 w-5 text-indigo-800 hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                </a>
                @if($user->id !== auth()->id())
                  <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 rounded hover:bg-gray-100 transition-colors duration-200" title="Delete User">
                      <svg class="h-5 w-5 text-red-600 hover:text-red-800 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                      </svg>
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="px-2 md:px-4 py-4 text-center text-gray-500 text-sm">No users found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Footer -->
  @livewire('footer')

  <script>
  const accountBtn = document.getElementById('account-button');
  const accountMenu = document.getElementById('account-menu');

  // Toggle dropdown on click
  accountBtn.addEventListener('click', () => {
    accountMenu.classList.toggle('hidden');
  });

  accountBtn.addEventListener('mouseleave', () => {
    // only hide if not clicked open
    setTimeout(() => {
      if (!accountMenu.matches(':hover')) {
        accountMenu.classList.add('hidden');
      }
    }, 200);
  });
  accountMenu.addEventListener('mouseleave', () => {
    accountMenu.classList.add('hidden');
  });
  </script>
</body>
</html>