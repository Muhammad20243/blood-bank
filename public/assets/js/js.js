  const profileIcon = document.getElementById('profileIcon');
  const profileDropdown = document.getElementById('profileDropdown');
  const notificationIcon = document.getElementById('notificationIcon');
  const notificationDropdown = document.getElementById('notificationDropdown');

  document.addEventListener("click", function (e) {
    const isNotifClick = notificationIcon.contains(e.target);
    const isProfileClick = profileIcon.contains(e.target);

    // الإشعارات
    if (isNotifClick) {
      notificationDropdown.classList.toggle("show");
      profileDropdown.classList.remove("show");
    } else if (!notificationDropdown.contains(e.target)) {
      notificationDropdown.classList.remove("show");
    }

    // البروفايل
    if (isProfileClick) {
      profileDropdown.classList.toggle("show");
      notificationDropdown.classList.remove("show");
    } else if (!profileDropdown.contains(e.target)) {
      profileDropdown.classList.remove("show");
    }
  });