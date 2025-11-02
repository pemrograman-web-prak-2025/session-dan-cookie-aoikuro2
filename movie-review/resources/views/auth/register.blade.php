<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register — MovieReview</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-900 text-gray-100 flex items-center justify-center">
  <div class="w-full max-w-md bg-gray-800 rounded-lg shadow-lg p-6">
    <h1 class="text-2xl font-bold mb-4 text-center">Create account</h1>

    @if($errors->any())
      <div class="bg-red-600 text-white text-sm p-3 rounded mb-4">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('auth.register.store') }}">
      @csrf

      <label class="block mb-2 text-sm">Username</label>
      <input name="name" value="{{ old('name') }}" required
        class="w-full mb-3 px-3 py-2 rounded bg-gray-900 border border-gray-700 placeholder-gray-500" />

      <label class="block mb-2 text-sm">Password</label>
      <input type="password" name="password" required
        class="w-full mb-3 px-3 py-2 rounded bg-gray-900 border border-gray-700 placeholder-gray-500" />

      <label class="block mb-2 text-sm">Confirm password</label>
      <input type="password" name="password_confirmation" required
        class="w-full mb-4 px-3 py-2 rounded bg-gray-900 border border-gray-700 placeholder-gray-500" />

      <button type="submit" class="w-full bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded hover:bg-yellow-400">
        Register
      </button>
    </form>

    <p class="text-center text-sm text-gray-400 mt-4">
      Already registered?
      <a href="{{ route('login') }}" class="text-yellow-400 hover:underline">Login</a>
    </p>
  </div>
</body>
</html>
