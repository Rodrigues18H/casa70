function toggleSidebar() {
  document.querySelector(".sidebar").classList.toggle("open");
}

document.addEventListener("click", function (event) {
  var sidebar = document.querySelector(".sidebar");
  var toggle = document.querySelector(".sidebar-toggle");
  if (
    window.innerWidth <= 768 &&
    sidebar.classList.contains("open") &&
    !sidebar.contains(event.target) &&
    !toggle.contains(event.target)
  ) {
    sidebar.classList.remove("open");
  }
});
