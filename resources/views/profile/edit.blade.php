<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Profile - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <div class="max-w-2xl mx-auto">
      <h2 class="text-3xl font-bold text-gray-800 mb-6">Edit Profile</h2>

      <form action="{{ route('profile.update') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
          <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        @if($user->isDeveloper() || $user->isAdmin())
        <div class="mb-4">
          <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
          <select name="role" id="role" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            <option value="developer" {{ old('role', $user->role) == 'developer' ? 'selected' : '' }}>Developer</option>
            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>System Admin</option>
            <option value="standard_user" {{ old('role', $user->role) == 'standard_user' ? 'selected' : '' }}>Standard User</option>
          </select>
          @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        @endif

        <div class="mb-4">
          <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password (required to change password)</label>
          <input type="password" name="current_password" id="current_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
          @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="password" class="block text-sm font-medium text-gray-700">New Password (leave blank to keep current)</label>
          <input type="password" name="password" id="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
          @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
          <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex justify-end space-x-3">
          <a href="{{ route('profile.show') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</a>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update Profile</button>
        </div>
      </form>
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