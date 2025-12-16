<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SNNHS Sports Activity Hub</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- External CSS -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

  <style>
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>

<body class="index-page-body">

<!-- ================= NAVBAR ================= -->
<header class="navbar">
  <div class="nav-left">
    <img src="{{ asset('img/snnhslogo.png') }}" class="logo" alt="SNNHS Logo">
  </div>

  <div class="nav-right">
    <nav class="nav-center">
      <ul>
        <li><a href="#home" class="nav-link active">Home</a></li>
        <li><a href="#about" class="nav-link">About Us</a></li>
        <li><a href="#teams" class="nav-link">Teams</a></li>
      </ul>
    </nav>

    {{-- AUTH BUTTONS --}}
    @guest
        <a class="btn-outline" href="{{ route('login') }}">Login</a>
        <a class="btn-filled" href="{{ route('signup') }}">Sign Up</a>
    @endguest

    @auth
        <a class="btn-outline" href="{{ route('dashboard') }}">Dashboard</a>

        <div class="relative">
            <button onclick="toggleProfileDropdown()" class="btn-filled">
                Profile
            </button>

            <div id="profileDropdown"
                 class="hidden absolute right-0 mt-2 w-40 bg-white shadow-lg rounded-lg py-2 text-sm">

                <a href="{{ route('admin_profile.index') }}"
                   class="block px-4 py-2 hover:bg-gray-100">
                   Admin Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    @endauth
  </div>
</header>

<!-- ================= HOME ================= -->
<section id="home" class="hero">
  <h1 class="headline">SNNHS SPORTS ACTIVITY HUB</h1>
  <p class="subheadline">
    Track events, manage teams, and monitor athlete participation for
    Surigao del Norte National High School.
  </p>

  <div class="features-grid">
    <div class="feature"><strong>Schedule</strong></div>
    <div class="feature"><strong>Teams</strong></div>
    <div class="feature"><strong>Participation</strong></div>
    <div class="feature"><strong>Achievements</strong></div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section id="about" class="section about-section">
  <h2 class="section-title">About Us</h2>
  <p class="section-text">
    The SNNHS Sports Activity Hub is a centralized platform designed to manage
    sports-related activities at Surigao del Norte National High School.
  </p>
  <p class="section-text">
    Our mission is to promote organized sports management, transparency,
    and student engagement through modern digital solutions.
  </p>
</section>

<!-- ================= TEAMS ================= -->
<section id="teams" class="section teams-section">
  <h2 class="section-title">Our Teams</h2>

  <div class="teams-grid">
    <div class="team-card">Basketball Team</div>
    <div class="team-card">Volleyball Team</div>
    <div class="team-card">Soccer Team</div>
    <div class="team-card">Athletics Team</div>
  </div>
</section>

<!-- ================= SCRIPT ================= -->
<script>
function toggleProfileDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('hidden');
}

window.addEventListener('click', function (e) {
    const dropdown = document.getElementById('profileDropdown');
    if (!e.target.closest('.relative')) {
        dropdown?.classList.add('hidden');
    }
});
</script>

</body>
</html>
