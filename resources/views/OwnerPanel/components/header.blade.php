<aside id="sidebar" class="fixed md:static inset-y-0 left-0 w-64 bg-orange-500 flex flex-col text-white shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
  <div class="flex justify-between items-center px-6 py-6 border-b border-orange-400">
    <h2 class="text-2xl font-bold">🐾 Petz Admin</h2>
    <button id="closeBtn" class="md:hidden text-white hover:text-orange-200 focus:outline-none">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </button>
  </div>

  <nav class="flex-1 px-4 py-6 space-y-2">
    <a href="{{ url('/') }}" class="block px-4 py-2 rounded-lg hover:bg-orange-600">Home</a>
    <a href="{{ url('/owner/home') }}" class="block px-4 py-2 rounded-lg hover:bg-orange-600">Dashboard</a>
    <a href="{{ url('/owner/appointments') }}" class="block px-4 py-2 rounded-lg hover:bg-orange-600">Appointments</a>
    <a href="{{ url('/owner/orders') }}" class="block px-4 py-2 rounded-lg hover:bg-orange-600">Order History</a>
    <a href="{{ url('/owner/reports') }}" class="block px-4 py-2 rounded-lg hover:bg-orange-600">Reports History</a>
    <a href="{{ url('/profile') }}" class="block px-4 py-2 rounded-lg hover:bg-orange-600">Profile</a>
  </nav>
  <div class="px-6 py-4 border-t border-orange-400">
    <a href="{{ url('/logout') }}">
      <button class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">Logout</button>
    </a>
  </div>
</aside>