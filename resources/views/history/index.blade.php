<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>History Logs - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center font-poppins">History Logs</h2>

    <!-- Activity Logs Table -->
    <div class="bg-white p-4 md:p-6 rounded-lg shadow-md overflow-x-auto">
      <table class="w-full table-auto min-w-full md:min-w-0">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Date & Time</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">User</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Action</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium">Model</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium hidden sm:table-cell">Description</th>
            <th class="px-2 md:px-4 py-2 text-left text-xs md:text-sm font-medium hidden md:table-cell">IP Address</th>
          </tr>
        </thead>
        <tbody>
          @forelse($activityLogs as $log)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-2 md:px-4 py-2 text-sm">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
            <td class="px-2 md:px-4 py-2 text-sm">{{ $log->user ? $log->user->name : 'System' }}</td>
            <td class="px-2 md:px-4 py-2">
              <span class="px-2 py-1 rounded text-sm
                @if($log->action === 'created') bg-green-100 text-green-800
                @elseif($log->action === 'updated') bg-blue-100 text-blue-800
                @elseif($log->action === 'deleted') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800
                @endif">
                {{ ucfirst($log->action) }}
              </span>
            </td>
            <td class="px-2 md:px-4 py-2 text-sm">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</td>
            <td class="px-2 md:px-4 py-2 text-sm hidden sm:table-cell">{{ $log->description }}</td>
            <td class="px-2 md:px-4 py-2 text-sm hidden md:table-cell">{{ $log->ip_address ?: 'N/A' }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="px-2 md:px-4 py-4 text-center text-gray-500 text-sm">No activity logs found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>

      <!-- Pagination -->
      @if($activityLogs->hasPages())
        <div class="mt-4">
          {{ $activityLogs->links() }}
        </div>
      @endif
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