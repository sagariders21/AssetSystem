<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Account Info - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <div class="max-w-2xl mx-auto">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Account Information</h2>
        <a href="{{ route('profile.edit') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit Profile</a>
      </div>

      @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
          {{ session('success') }}
        </div>
      @endif

      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Role</label>
            <p class="mt-1 text-sm text-gray-900">
              <span class="px-2 py-1 rounded text-xs font-medium
                @if($user->role === 'developer') bg-purple-100 text-purple-800
                @elseif($user->role === 'admin') bg-blue-100 text-blue-800
                @else bg-gray-100 text-gray-800
                @endif">
                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
              </span>
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Member Since</label>
            <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Last Updated</label>
            <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('M d, Y \a\t H:i') }}</p>
          </div>
        </div>
      </div>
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