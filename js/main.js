// js/main.js

// App Start
document.addEventListener('DOMContentLoaded', () => {
  setupNavigation();
});

// Setup UI Interaction Logic
function setupNavigation() {
  document.addEventListener('click', (e) => {
    
    // Sidebar Navigation logic using standard URL redirects instead of JS fetch
    const navItem = e.target.closest('.club-nav-item');
    if (navItem) {
      e.preventDefault();
      const pageName = navItem.getAttribute('data-page');
      // Redirect to the PHP routing structure
      window.location.href = `index.php?page=${pageName}`;
    }

    // Mobile Menu Toggle Logic
    const menuBtn = e.target.closest('#clubMobileMenuToggle');
    if (menuBtn) {
      const sidebar = document.getElementById('clubSidebar');
      if (sidebar) sidebar.classList.toggle('is-open');
    }

    // Profile Dropdown Logic
    const profileToggle = e.target.closest('#clubProfileDropdownToggle');
    if (profileToggle) {
      const dropdown = document.getElementById('clubProfileDropdown');
      if (dropdown) dropdown.classList.toggle('is-open');
    } else {
      // Close dropdown if clicked outside
      const dropdown = document.getElementById('clubProfileDropdown');
      if (dropdown) dropdown.classList.remove('is-open');
    }
  });
}