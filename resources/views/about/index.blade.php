<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - Asset System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <!-- Navigation Bar -->
  @livewire('navigation-bar')

  <!-- Main Content -->
  <div class="p-6">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center font-poppins">About Asset System</h1>

      <!-- Hero Section -->
      <div class="bg-white p-8 rounded-lg shadow-md mb-8">
        <div class="text-center mb-8">
          <h2 class="text-3xl font-semibold text-indigo-800 mb-4">Streamlining Asset Management</h2>
          <p class="text-lg text-gray-600">
            Our comprehensive asset management system helps organizations efficiently track, manage, and maintain their valuable assets.
          </p>
        </div>

        <!-- Mission Statement -->
        <div class="grid md:grid-cols-2 gap-8 mb-8">
          <div class="bg-indigo-50 p-6 rounded-lg">
            <h3 class="text-xl font-semibold text-indigo-800 mb-3">Our Mission</h3>
            <p class="text-gray-700">
              To provide organizations with powerful, user-friendly tools that simplify asset management processes,
              reduce operational costs, and improve overall efficiency.
            </p>
          </div>

          <div class="bg-green-50 p-6 rounded-lg">
            <h3 class="text-xl font-semibold text-green-800 mb-3">Our Vision</h3>
            <p class="text-gray-700">
              To be the leading asset management solution that empowers businesses worldwide to optimize
              their asset lifecycle management.
            </p>
          </div>
        </div>

        <!-- Features -->
        <div class="mb-8">
          <h3 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Key Features</h3>
          <div class="grid md:grid-cols-3 gap-6">
            <div class="text-center">
              <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <h4 class="font-semibold text-gray-800 mb-2">Comprehensive Tracking</h4>
              <p class="text-gray-600 text-sm">Track all your assets with detailed specifications and maintenance history.</p>
            </div>

            <div class="text-center">
              <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
              </div>
              <h4 class="font-semibold text-gray-800 mb-2">User Management</h4>
              <p class="text-gray-600 text-sm">Role-based access control with developer, admin, and standard user permissions.</p>
            </div>

            <div class="text-center">
              <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
              </div>
              <h4 class="font-semibold text-gray-800 mb-2">Analytics & Reports</h4>
              <p class="text-gray-600 text-sm">Generate detailed reports and insights on asset utilization and maintenance.</p>
            </div>
          </div>
        </div>

        <!-- Technology Stack -->
        <div class="bg-gray-50 p-6 rounded-lg">
          <h3 class="text-2xl font-semibold text-gray-800 mb-4 text-center">Built With Modern Technology</h3>
          <div class="flex flex-wrap justify-center gap-4">
            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">Laravel</span>
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">Livewire</span>
            <span class="bg-cyan-100 text-cyan-800 px-3 py-1 rounded-full text-sm font-medium">Alpine.js</span>
            <span class="bg-teal-100 text-teal-800 px-3 py-1 rounded-full text-sm font-medium">Tailwind CSS</span>
            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">MySQL</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  @livewire('footer')
</body>
</html>