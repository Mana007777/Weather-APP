<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>WeatherApp</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-800 text-white min-h-screen">

  <nav class="bg-gray-800 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        
        <!-- Left: Logo -->
        <a href="/" class="text-2xl font-bold hover:text-blue-400 transition">
          WeatherApp
        </a>

        <!-- Right: Search + Auth Links -->
        <div class="flex items-center space-x-6">

          <!-- Search form -->
          <form class="relative">
            <input
              type="text"
              name="query"
              value="{{ request('query') }}"
              placeholder="Search city..."
              class="rounded-md py-1 pl-3 pr-10 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-900"
            />
            <button
              type="submit"
              class="absolute right-1 top-1 text-gray-900 hover:text-blue-600"
              aria-label="Search"
            >
              🔍
            </button>
          </form>


        @auth
         <x-notification-bell />
        @endauth


          <!-- Links -->
          @guest
             <ul class="flex space-x-6">
            <li><a href="/login" class="hover:text-blue-400 transition">Login</a></li>
            <li><a href="/register" class="hover:text-blue-400 transition">Register</a></li>
          </ul>
          @endguest
            @auth
                <ul class="flex items-center space-x-6">
                  
                    <li>
                        <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center border-2 border-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </li>

                   
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="hover:text-blue-400 transition bg-transparent border-none p-0 m-0 cursor-pointer">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            @endauth

         </div>
      </div>
    </div>
  </nav>

  <!-- Your main content -->
  <main class="max-w-screen-xl mx-auto p-6 sm:p-10 md:p-16">
    <x-form-grid :weather="$weather" />
    <hr class="h-0.5 bg-gradient-to-r from-transparent via-gray-500 to-transparent my-8 border-0" />

    <x-related />
  </main>

</body>
</html>
