<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
      @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

  <body class="bg-gray-900 min-h-screen flex items-center justify-center">
  <div class="w-96 backdrop-blur-lg bg-opacity-80 rounded-lg shadow-lg p-5 bg-gray-900 text-white">
    <h2 class="text-2xl font-bold pb-5 text-center">Register</h2>
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="mb-4">
        <label for="name" class="block mb-2 text-sm font-medium">Full Name</label>
        <input
          type="text"
          id="name"
          name="name"
          class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full py-2.5 px-4"
          placeholder="John Doe"
          required
          value="{{ old('name') }}"
        >
      </div>
      <div class="mb-4">
        <label for="email" class="block mb-2 text-sm font-medium">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full py-2.5 px-4"
          placeholder="john@mail.com"
          required
          value="{{ old('email') }}"
        >
      </div>
      <div class="mb-4">
        <label for="password" class="block mb-2 text-sm font-medium">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full py-2.5 px-4"
          placeholder="*********"
          required
        >
      </div>
      <div class="mb-6">
        <label for="password_confirmation" class="block mb-2 text-sm font-medium">Confirm Password</label>
        <input
          type="password"
          id="password_confirmation"
          name="password_confirmation"
          class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full py-2.5 px-4"
          placeholder="*********"
          required
        >
      </div>
      <button
        type="submit"
        class="text-white bg-purple-600 hover:bg-purple-700 focus:ring-2 focus:ring-blue-300 font-medium rounded-lg text-sm py-2.5 px-5 w-full"
      >
        Register
      </button>
      <p class="mt-4 text-center text-sm">
        Already have an account?
        <a href="{{ route('login') }}" class="underline hover:text-blue-400 cursor-pointer">Login</a>
      </p>
    </form>
  </div>
</body>
</html>