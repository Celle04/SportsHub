<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Sign Up - SNNHS Sports Activity Hub</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- App CSS -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
<div class="login-page-body">
  <div class="login-container">

    <!-- LEFT SECTION -->
    <div class="login-left">
      <h1>SNNHS<br>Sports Activity Hub</h1>
      <img src="{{ asset('img/snnhslogo.png') }}" alt="School Logo" />
    </div>

    <!-- RIGHT SECTION -->
    <div class="login-right">
      <h2>Create Account</h2>

      {{-- ERROR MESSAGE --}}
      @if ($errors->any())
          <p style="color:red;">{{ $errors->first() }}</p>
      @endif

      <!-- SIGNUP FORM -->
      <form action="{{ route('signup.submit') }}" method="POST">
        @csrf

        <input
          type="text"
          name="name"
          placeholder="Full Name"
          value="{{ old('name') }}"
          required
        />

        <input
          type="email"
          name="email"
          placeholder="Email"
          value="{{ old('email') }}"
          required
        />

        <input
          type="password"
          name="password"
          placeholder="Password"
          required
        />

        <input
          type="password"
          name="password_confirmation"
          placeholder="Confirm Password"
          required
        />

        <button type="submit">Sign Up</button>
      </form>

      <div class="login-footer">
        <a href="{{ route('login') }}">Already have an account?</a>
      </div>
    </div>

  </div>
</div>
</body>
</html>
