<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login — MovieReview</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-900 text-gray-100 flex items-center justify-center">
  <div class="w-full max-w-md bg-gray-800 rounded-lg shadow-lg p-6">
    <h1 class="text-2xl font-bold mb-4 text-center">MovieReview — Login</h1>

    {{-- Error message --}}
    @if($errors->any())
      <div class="bg-red-600 text-white text-sm p-3 rounded mb-4">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('auth.login.store') }}">
      @csrf

      {{-- Username --}}
      <label class="block mb-2 text-sm">Username</label>
      <input
        name="name"
        value="{{ old('name', request()->cookie('remember_name')) }}"
        required
        class="w-full mb-3 px-3 py-2 rounded bg-gray-900 border border-gray-700 placeholder-gray-500"
      />

      {{-- Password --}}
      <label class="block mb-2 text-sm">Password</label>
      <input
        type="password"
        name="password"
        required
        class="w-full mb-4 px-3 py-2 rounded bg-gray-900 border border-gray-700 placeholder-gray-500"
      />

      {{-- Remember Me --}}
      <div class="flex items-center mb-4">
        <input type="checkbox" name="remember" id="remember"
          class="mr-2 h-4 w-4 text-yellow-500 border-gray-700 rounded"
          {{ request()->cookie('remember_name') ? 'checked' : '' }}>
        <label for="remember" class="text-sm text-gray-300">Remember me</label>
      </div>

      {{-- Submit button --}}
      <button type="submit"
        class="w-full bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded hover:bg-yellow-400">
        Login
      </button>
    </form>

    <p class="text-center text-sm text-gray-400 mt-4">
      Don't have an account?
      <a href="{{ route('auth.register') }}" class="text-yellow-400 hover:underline">Register</a>
    </p>
  </div>
</body>
</html>
