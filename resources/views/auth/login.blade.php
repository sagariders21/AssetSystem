<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  </head>
<body class="bg-gradient-to-b from-indigo-800 to-indigo-600 bg-center flex flex-col min-h-screen">
<!-- Navigation Bar -->
@livewire('navigation-bar')

<div class="flex items-center justify-center flex-1">
<form action="/login" method="post" class="border-2 border-black border-solid bg-white p-8 rounded-lg shadow-md w-full max-w-sm">
    @csrf
    <h1 class="text-2xl font-poppins font-medium mb-6 text-center">SIGN IN</h1>

    <!-- Error Messages -->
    @if ($errors->any())
      <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Email -->
    <div class="mb-4">
      <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
      <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email') }}"
        placeholder="you@example.com"
        autocomplete="email"
        required
        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
    </div>

    <!-- Password -->
    <div class="mb-6">
      <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
      <input
        type="password"
        id="password"
        name="password"
        placeholder="Enter your password"
        autocomplete="current-password"
        required
        minlength="8"
        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
    </div>

    <!-- Submit -->
    <button
      type="submit"
      class="w-full bg-indigo-600 hover:bg-indigo-800 text-white py-2 px-4 rounded-md font-semibold hover:bg-blue-700 transition-colors"
    >
      Log in
    </button>

    <!-- Sign up link -->
    <p class="mt-4 text-center text-gray-600">
      Don’t have an account?
      <a href="/register" class="text-indigo-600 hover:underline font-medium">register</a>
    </p>
  </form>
</div>