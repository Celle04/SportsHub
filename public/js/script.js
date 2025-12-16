
/* ------------------ Page initialization ------------------ */

document.addEventListener('DOMContentLoaded', () => {
  // Render the correct content based on the page attribute
  const page = document.body.getAttribute('data-page');

  // Highlight active nav item (server-side anchor already active, but keep consistent)
  document.querySelectorAll('.nav-item').forEach(item => {
    // if the href ends with the current page, ensure .active present (works if links match)
    const href = item.getAttribute('href') || '';
    if (href.endsWith(page + '.html') || (page === 'dashboard' && href.includes('dashboard.html'))) {
      item.classList.add('active');
    } else {
      item.classList.remove('active');
    }
  });

  // Call appropriate renderer
  if (page === 'dashboard') {
    renderDashboardContent();
  } else if (page === 'teams') {
    renderTeamsContent();
  } else if (page === 'events') {
    renderEventsContent();
  } else if (page === 'participants') {
    renderParticipantsContent();
  }

  // Render lucide icons after content injection
  if (typeof lucide !== 'undefined') lucide.createIcons();
});

document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("profileMenuBtn");
    const dropdown = document.getElementById("profileDropdown");

    btn.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdown.classList.toggle("hidden");
    });

    // Close when clicking outside
    document.addEventListener("click", () => {
        dropdown.classList.add("hidden");
    });
});

// Highlight active nav link while scrolling
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
  let current = "";

  sections.forEach(section => {
    const sectionTop = section.offsetTop - 80;
    if (scrollY >= sectionTop) {
      current = section.getAttribute("id");
    }
  });

  navLinks.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href") === `#${current}`) {
      link.classList.add("active");
    }
  });
});
