<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Asset - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <div class="max-w-2xl mx-auto">
      <h2 class="text-3xl font-bold text-gray-800 mb-6">Edit Asset</h2>

      <form action="{{ route('assets.update', $asset) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label for="name" class="block text-sm font-medium text-gray-700">Asset Name</label>
          <input type="text" name="name" id="name" value="{{ old('name', $asset->name) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="type" class="block text-sm font-medium text-gray-700">Asset Type</label>
          <input type="text" name="type" id="type" value="{{ old('type', $asset->type) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="department" class="block text-sm font-medium text-gray-700">Department <span class="text-red-500">*</span></label>
          <select name="department" id="department" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            <option value="">Select Department</option>
            <option value="ACCOUNTING" {{ old('department', $asset->department) == 'ACCOUNTING' ? 'selected' : '' }}>ACCOUNTING</option>
            <option value="BILLING" {{ old('department', $asset->department) == 'BILLING' ? 'selected' : '' }}>BILLING</option>
            <option value="OPERATIONS" {{ old('department', $asset->department) == 'OPERATIONS' ? 'selected' : '' }}>OPERATIONS</option>
            <option value="LEGAL" {{ old('department', $asset->department) == 'LEGAL' ? 'selected' : '' }}>LEGAL</option>
            <option value="HR" {{ old('department', $asset->department) == 'HR' ? 'selected' : '' }}>HR</option>
            <option value="LASER/PRINTING" {{ old('department', $asset->department) == 'LASER/PRINTING' ? 'selected' : '' }}>LASER/PRINTING</option>
            <option value="IT" {{ old('department', $asset->department) == 'IT' ? 'selected' : '' }}>IT</option>
          </select>
          @error('department') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="cpu" class="block text-sm font-medium text-gray-700">CPU <span class="text-red-500">*</span></label>
          <input type="text" name="cpu" id="cpu" value="{{ old('cpu', $asset->cpu) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('cpu') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="ram" class="block text-sm font-medium text-gray-700">RAM <span class="text-red-500">*</span></label>
          <input type="text" name="ram" id="ram" value="{{ old('ram', $asset->ram) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('ram') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="storage" class="block text-sm font-medium text-gray-700">Storage <span class="text-red-500">*</span></label>
          <input type="text" name="storage" id="storage" value="{{ old('storage', $asset->storage) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('storage') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
          <label for="gpu" class="block text-sm font-medium text-gray-700">GPU <span class="text-red-500">*</span></label>
          <input type="text" name="gpu" id="gpu" value="{{ old('gpu', $asset->gpu) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
          @error('gpu') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        @if(Auth::user()->isDeveloper() || Auth::user()->isAdmin())
        <div class="mb-4">
          <label for="user_id" class="block text-sm font-medium text-gray-700">Assigned User <span class="text-red-500">*</span></label>
          <select name="user_id" id="user_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            <option value="">Select User</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}" {{ old('user_id', $asset->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
          </select>
          @error('user_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        @endif

        <div class="mb-4">
          <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
          <select name="status" id="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            <option value="active" {{ old('status', $asset->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $asset->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
          </select>
          @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-3">
          <a href="{{ route('assets.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</a>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update Asset</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  @livewire('footer')

</body>
</html>