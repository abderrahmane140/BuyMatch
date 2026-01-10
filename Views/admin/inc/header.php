<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
  <title>Athlete Dashboard</title>
</head>
<body class="bg-gray-100">
<div class="min-h-screen flex">
  <!-- Sidebar -->
  <div class="flex flex-col flex-none w-64 bg-white shadow-lg">
    <div class="space-y-6 px-4 py-6">
      <!-- Sidebar Logo -->
      <div class="shrink-0">
        <h1 class="font-bold text-2xl text-indigo-600 p-1">Buy Match</h1>
      </div>

      <!-- Sidebar Links -->
      <div class="space-y-2">
        <a href="/BuyMatch/admin" 
           class="block px-4 py-2 rounded-md text-sm font-medium bg-indigo-100 text-indigo-800 hover:bg-indigo-200 transition">
          <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
        </a>
        <a href="/BuyMatch/admin/organizers" 
           class="block px-4 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-200 hover:text-gray-900 transition">
          <i class="fa-solid fa-user-gear"></i> organizers
        </a>
        <a href="/BuyMatch/admin/users" 
           class="block px-4 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-200 hover:text-gray-900 transition">
          <i class="fa-solid fa-user"></i> Users
        </a>
        <a href="/BuyMatch/admin/matches" 
           class="block px-4 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-200 hover:text-gray-900 transition">
          <i class="fa-solid fa-futbol"></i> Matches
        </a>
      </div>
    </div>

    <!-- Sign Out at the bottom -->
    <div class="mt-auto px-4 py-6 border-t border-gray-200">
      <form action="/BuyMatch/logout" method="POST">
        <button 
        type="submit" 
        class="block px-4 py-2 rounded-md text-sm font-medium text-red-600 hover:bg-red-100 hover:text-red-700 transition">
        Sign Out
      </button>

      </form>
    </div>
  </div>

  <!-- Main Content Area -->
  <div class="flex-1 p-8">



