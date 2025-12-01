<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Asset System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<!-- Navigation Bar -->
@livewire('navigation-bar')

 <!-- Main Content -->
 <div class="max-w-7xl mx-auto px-6 py-8">
   <div class="mb-10 text-center">
     <h1 class="text-4xl font-bold text-gray-800 mb-2 font-poppins">Dashboard</h1>
     <p class="text-lg text-gray-600">Welcome back, {{ Auth::user()->name }}! Here's an overview of your assets.</p>
   </div>

   <!-- Dashboard Cards -->
   <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
     <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
       <div class="flex items-center justify-between mb-4">
         <h3 class="text-xl font-semibold text-gray-800">Total Assets</h3>
         <div class="p-3 bg-indigo-100 rounded-full">
           <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
           </svg>
         </div>
       </div>
       <p class="text-5xl font-bold text-indigo-600">{{ $totalAssets }}</p>
       <p class="text-sm text-gray-500 mt-2">Assets in system</p>
     </div>

     <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
       <div class="flex items-center justify-between mb-4">
         <h3 class="text-xl font-semibold text-gray-800">Active Assets</h3>
         <div class="p-3 bg-green-100 rounded-full">
           <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
           </svg>
         </div>
       </div>
       <p class="text-5xl font-bold text-green-600">{{ $activeAssets }}</p>
       <p class="text-sm text-gray-500 mt-2">Currently active</p>
     </div>

     <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
       <div class="flex items-center justify-between mb-4">
         <h3 class="text-xl font-semibold text-gray-800">Maintenance Due</h3>
         <div class="p-3 bg-yellow-100 rounded-full">
           <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
           </svg>
         </div>
       </div>
       <p class="text-5xl font-bold text-yellow-600">{{ $maintenanceAssets }}</p>
       <p class="text-sm text-gray-500 mt-2">Need attention</p>
     </div>
   </div>

   <!-- Recent Activity -->
   <div class="bg-white p-8 rounded-xl shadow-lg">
     <div class="flex items-center justify-between mb-6">
       <h3 class="text-2xl font-semibold text-gray-800">Recent Activity</h3>
       @if(Auth::user()->hasPermission('view_history'))
         <a href="/history" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View All</a>
       @endif
     </div>

     @if($recentActivities->count() > 0)
       <div class="space-y-4">
         @foreach($recentActivities as $activity)
           <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg">
             <div class="flex-shrink-0">
               @if($activity->action === 'created')
                 <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                   <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                   </svg>
                 </div>
               @elseif($activity->action === 'updated')
                 <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                   <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                   </svg>
                 </div>
               @elseif($activity->action === 'deleted')
                 <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                   <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                   </svg>
                 </div>
               @else
                 <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                   <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                   </svg>
                 </div>
               @endif
             </div>
             <div class="flex-1 min-w-0">
               <p class="text-sm font-medium text-gray-900">
                 {{ $activity->user ? $activity->user->name : 'System' }}
                 <span class="text-gray-500">
                   @if($activity->action === 'created')
                     created
                   @elseif($activity->action === 'updated')
                     updated
                   @elseif($activity->action === 'deleted')
                     deleted
                   @else
                     performed action on
                   @endif
                 </span>
                 <span class="font-medium">{{ class_basename($activity->model_type) }} #{{ $activity->model_id }}</span>
               </p>
               <p class="text-sm text-gray-600 mt-1">{{ $activity->description }}</p>
               <p class="text-xs text-gray-400 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
             </div>
           </div>
         @endforeach
       </div>
     @else
       <div class="text-center py-12">
         <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
         </svg>
         <p class="text-gray-500 text-lg">No recent activity to display.</p>
         <p class="text-gray-400 text-sm mt-2">Activity logs will appear here when assets are created, updated, or maintained.</p>
       </div>
     @endif
   </div>
 </div>

 <!-- Footer -->
 @livewire('footer')

</body>
</html>
