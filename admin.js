const adminUserBtn = document.getElementById("adminUserBtn");
const adminDropdown = document.getElementById("adminDropdown");

adminUserBtn.addEventListener("click", function (e) {
  e.stopPropagation();
  adminDropdown.classList.toggle("show");
});

document.addEventListener("click", function () {
  adminDropdown.classList.remove("show");
});

const adminLogoutBtn = document.getElementById("adminLogoutBtn");

adminLogoutBtn.addEventListener("click", function (e) {
  e.preventDefault(); 
  window.location.href = "logout.php";
});

const burgerBtn = document.getElementById('burgerBtn');
const sidebar = document.querySelector('.sidebar');
const overlay = document.getElementById('sidebarOverlay');

burgerBtn.addEventListener('click', () => {
  sidebar.classList.toggle('open');
  overlay.classList.toggle('open');
});

overlay.addEventListener('click', () => {
  sidebar.classList.remove('open');
  overlay.classList.remove('open');
});