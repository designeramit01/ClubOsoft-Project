<?php
// Editor ko batane ke liye ki $page exist karta hai
/** @var string $page */
$page = $page ?? 'dashboard'; 
?>

<aside class="club-sidebar" id="clubSidebar">
  <div class="club-sidebar__brand">
    <div class="club-sidebar__logo">
      <img src="../assets/Logo 003.png" alt="CluboSoft Logo" class="club-sidebar__logo-img" />
    </div>
  </div>

  <nav class="club-sidebar__nav">
    <p class="club-sidebar__section-label">MAIN</p>
    
    <button class="club-nav-item <?= ($page == 'dashboard') ? 'is-active' : '' ?>" data-page="dashboard">
      <i class="bi bi-grid-1x2 club-nav-item__icon"></i>
      <span class="club-nav-item__label">Dashboard</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'members') ? 'is-active' : '' ?>" data-page="members">
      <i class="bi bi-people club-nav-item__icon"></i>
      <span class="club-nav-item__label">Members</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'events') ? 'is-active' : '' ?>" data-page="events">
      <i class="bi bi-calendar-event club-nav-item__icon"></i>
      <span class="club-nav-item__label">Events</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'puja') ? 'is-active' : '' ?>" data-page="puja">
      <i class="bi bi-lightning-charge club-nav-item__icon"></i>
      <span class="club-nav-item__label">Puja</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'programs') ? 'is-active' : '' ?>" data-page="programs">
      <i class="bi bi-music-note-beamed club-nav-item__icon"></i>
      <span class="club-nav-item__label">Programs</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'gallery') ? 'is-active' : '' ?>" data-page="gallery">
      <i class="bi bi-images club-nav-item__icon"></i>
      <span class="club-nav-item__label">Gallery</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'finance') ? 'is-active' : '' ?>" data-page="finance">
      <i class="bi bi-cash-coin club-nav-item__icon"></i>
      <span class="club-nav-item__label">Finance</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'reports') ? 'is-active' : '' ?>" data-page="reports">
      <i class="bi bi-graph-up club-nav-item__icon"></i>
      <span class="club-nav-item__label">Reports</span>
    </button>
    
    <button class="club-nav-item <?= ($page == 'settings') ? 'is-active' : '' ?>" data-page="settings">
      <i class="bi bi-gear club-nav-item__icon"></i>
      <span class="club-nav-item__label">Settings</span>
    </button>
    
  </nav>
</aside>