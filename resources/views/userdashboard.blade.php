<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>SNNHS Sports Activity Hub - Dashboard</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body class="dashboard-body">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <img src="{{ asset('img/snnhslogo.png') }}" alt="Logo" class="logo" />

    <a href="{{ route('dashboard') }}" class="active"><i>🏠</i>Dashboard</a>
    <a href="{{ route('team') }}"><i>👥</i>Teams</a>
    <a href="{{ route('events') }}"><i>📅</i>Events</a>
    <a href="{{ route('participation') }}"><i>📊</i>Participation</a>

    <div class="bottom">
      <a href="{{ route('profile.show', auth()->user()->id) }}">Profile</a>
    </div>
  </aside>

  <!-- MAIN -->
  <section class="main">

    <!-- HEADER -->
    <div class="header">
      <div>
        <h3>Welcome to</h3>
        <h2>SNNHS SPORTS ACTIVITY HUB</h2>
      </div>

      <div class="user-section">

        <!-- NOTIFICATIONS -->
        <i id="notificationBtn" style="font-size: 20px; cursor: pointer;">🔔</i>

        <div class="notification-popup" id="notificationPopup">
          <div class="popup-header">
            <h4>Notifications</h4>
          </div>

          <div class="notification-list">
            <div class="notification-item">Track & Field Meet Tomorrow at 7 AM</div>
            <div class="notification-item">You Placed 1st in the Intramurals 100m Dash!</div>
            <div class="notification-item">Your request to join Thunderbolts Club has been approved.</div>
            <div class="notification-item">New training schedule posted by Coach Smith</div>
            <div class="notification-item">Announcement: Sports uniforms available next week.</div>
            <div class="notification-item">Reminder: Race warm-up begins at 8:30 AM</div>
            <div class="notification-item">Uniform Fitting: Available this week</div>
            <div class="notification-item">Athlete Spotlight: Star sprinter of the month!</div>
            <div class="notification-item">Weather Alert: Event may be delayed</div>
          </div>
        </div>

        <!-- PROFILE -->
        <div style="position: relative;">
          <img src="{{ asset('assets/images/snnhslogo.png') }}" id="profileBtn" alt="Profile" />

          <div class="profile-popup" id="profilePopup">
            <div class="popup-header">

              <!-- ✅ FIXED LOGOUT -->
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                  style="
                    background: none;
                    border: none;
                    color: red;
                    cursor: pointer;
                    font-size: 13px;
                    margin-top: 15px;
                    width: 100%;
                    text-align: center;
                  ">
                  Log Out
                </button>
              </form>

            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

      <!-- HERO -->
      <div class="hero-section">

        <div class="hero-banner">
          <img src="{{ asset('assets/images/mabuhay-atletang-pilipino-carousel.webp') }}" alt="Athletes">
        </div>

        <!-- STATS -->
        <div class="dashboard-cards overlap">

          <!-- TOTAL ATHLETES -->
          <div class="stat-card dark-card-1">
            <div class="card-header">
              <h4>TOTAL ATHLETES</h4>
              <span class="card-count">309 registered</span>
            </div>

            <ul class="card-list modern">
              <li>
                <img src="{{ asset('assets/images/snnhslogo.png') }}">
                <span class="name">Yuka Saso</span>
                <span class="role">Golf</span>
              </li>
              <li>
                <img src="{{ asset('assets/images/snnhslogo.png') }}">
                <span class="name">Kristina Knott</span>
                <span class="role">Athletics</span>
              </li>
              <li>
                <img src="{{ asset('assets/images/snnhslogo.png') }}">
                <span class="name">Kurt Barbosa</span>
                <span class="role">Taekwondo</span>
              </li>
            </ul>
          </div>

          <!-- ACTIVE TEAMS -->
          <div class="stat-card dark-card">
            <div class="card-header">
              <h4>ACTIVE TEAMS</h4>
              <span class="card-count">12 clubs</span>
            </div>

            <ul class="card-list modern">
              <li>
                <img src="{{ asset('assets/images/s-l1200.jpg') }}">
                <span class="name">Lakers</span>
                <span class="role">Basketball</span>
              </li>
              <li>
                <img src="{{ asset('assets/images/badminton-logo-free-vector.jpg') }}">
                <span class="name">Team B</span>
                <span class="role">Badminton</span>
              </li>
              <li>
                <img src="{{ asset('assets/images/images.jpg') }}">
                <span class="name">Ateneo</span>
                <span class="role">Volleyball</span>
              </li>
            </ul>
          </div>

        </div>
      </div>

      <!-- CALENDAR -->
      <div class="calendar-container">
        <div class="calendar-header">
          <button>&lt;</button>
          <span>October 2025</span>
          <button>&gt;</button>
        </div>

        <table class="calendar">
          <thead>
            <tr>
              <th>S</th><th>M</th><th>T</th><th>W</th><th>T</th><th>F</th><th>S</th>
            </tr>
          </thead>
          <tbody>
            <tr><td></td><td></td><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td></tr>
            <tr><td>8</td><td>9</td><td>10</td><td>11</td><td>12</td><td>13</td><td>14</td></tr>
            <tr><td>15</td><td class="today">16</td><td>17</td><td>18</td><td>19</td><td>20</td><td>21</td></tr>
            <tr><td>22</td><td>23</td><td>24</td><td>25</td><td>26</td><td>27</td><td>28</td></tr>
            <tr><td>29</td><td>30</td><td>31</td></tr>
          </tbody>
        </table>

        <div class="events">
          <h4>Upcoming Events</h4>
          <ul>
            <li>🏃 Athletic Division Meet <br><span>Oct 16–18</span></li>
            <li>🏀 Batang Pinoy <br><span>Oct 25–31</span></li>
          </ul>
        </div>
      </div>

    </div>

    <!-- HIGHLIGHTS -->
    <div class="highlights">
      <h4>Highlights</h4>
      <div class="highlight-grid">
        <div class="highlight-card">
          <img src="{{ asset('assets/images/Carlos_Yulo_998ca13793.jpg') }}">
          <p>Carlos Yulo</p>
        </div>
        <div class="highlight-card">
          <img src="{{ asset('assets/images/thediplomat_2021-07-29-3.jpg') }}">
          <p>Hidilyn Diaz</p>
        </div>
        <div class="highlight-card">
          <img src="{{ asset('assets/images/000_9KK7U2.jpg') }}">
          <p>Carlo Paalam</p>
        </div>
        <div class="highlight-card">
          <img src="{{ asset('assets/images/1671546.webp') }}">
          <p>EJ Obiena</p>
        </div>
      </div>
    </div>

  </section>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
