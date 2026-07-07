<header class="club-header">
  <div class="club-header__left">
    <button class="club-header__menu-btn" id="clubMobileMenuToggle" aria-label="Toggle menu">
      <i class="bi bi-list"></i>
    </button>
    <div class="club-header__search">
      <i class="bi bi-search club-header__search-icon"></i>
      <input type="search" class="club-header__search-input" placeholder="Search members, events..." />
    </div>
  </div>

  <div class="club-header__right">
    <button class="club-header__icon-btn" aria-label="Notifications">
      <i class="bi bi-bell"></i>
      <span class="club-badge club-badge--lime">3</span>
    </button>
    <button class="club-header__icon-btn" aria-label="Messages">
      <i class="bi bi-chat-dots"></i>
    </button>
    <div class="club-header__profile">
      <div class="club-header__avatar">AK</div>
      <div class="club-header__profile-meta">
        <span class="club-header__profile-name">Admin</span>
        <span class="club-header__profile-role">Super Admin</span>
      </div>
      <button class="club-header__dropdown-toggle" id="clubProfileDropdownToggle" aria-label="Profile menu">
        <i class="bi bi-chevron-down"></i>
      </button>
      <div class="club-header__dropdown" id="clubProfileDropdown">
        <button class="club-dropdown__item"><i class="bi bi-person"></i> Profile</button>
        <button class="club-dropdown__item"><i class="bi bi-shield-lock"></i> Roles</button>
        <button class="club-dropdown__item"><i class="bi bi-box-arrow-right"></i> Logout</button>
      </div>
    </div>
  </div>
</header>
