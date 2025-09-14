<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Petz Admin Panel</title>
  <link rel="stylesheet" href="{{ asset('assets/css/petcare-custom.css')}}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <style>
    body {
      padding-top: 0 !important;
    }
  </style>
</head>

<body class="bg-gray-50 font-sans">
  <div class="flex h-screen">
    @include('OwnerPanel.components.header')
    
    <div class="flex-1 flex flex-col">
      <header class="flex justify-between items-center bg-white shadow px-6 py-4 border-b border-gray-200">
        <div class="flex items-center space-x-4">
          <!-- Open Button (visible on mobile only) -->
          <button id="openBtn" class="md:hidden text-orange-500 hover:text-orange-600 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
          <h1 class="text-xl font-semibold text-gray-700">Dashboard</h1>
        </div>
        <div class="flex items-center space-x-4">
          <div class="text-gray-600">Owner
            @if (session("ownername"))
            {{ session("ownername") }}
            @endif
          </div>
          <img src="https://i.pravatar.cc/40" alt="Admin Avatar" class="rounded-full w-10 h-10 border-2 border-teal-500" />
        </div>
      </header>


      @yield('main')
    </div>
    @include('OwnerPanel.components.footer')
  </div>