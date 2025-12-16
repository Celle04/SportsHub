<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Login - SNNHS Sports Activity Hub</title>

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
      <h2>Welcome</h2>

      {{-- ERROR MESSAGE --}}
      @if ($errors->any())
          <p style="color:red;">{{ $errors->first() }}</p>
      @endif

      {{-- SUCCESS MESSAGE --}}
      @if(session('success'))
          <p style="color: green;">{{ session('success') }}</p>
      @endif

      <!-- LOGIN FORM -->
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>


      <div class="login-footer">
        <a href="{{ route('signup') }}">Don’t have an account?</a>
        <a href="#">Forgot Password</a>
      </div>
    </div>

  </div>
</div>
</body>
</html>
