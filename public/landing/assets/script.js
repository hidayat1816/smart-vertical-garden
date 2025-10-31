window.addEventListener("scroll", () => {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});

const menuToggle = document.getElementById('menu-toggle');
const navLinks = document.getElementById('nav-links');

menuToggle.addEventListener('click', () => {
  menuToggle.classList.toggle('active');
  navLinks.classList.toggle('active');
});

// Kontrol video hero (pastikan autoplay dan mute bekerja di semua browser)
document.addEventListener('DOMContentLoaded', function() {
    const video = document.querySelector('.hero-bg');
    if (video) {
        video.play().catch(error => {
            console.log('Autoplay dicegah:', error);
            // Fallback: play saat user interact
            document.addEventListener('click', () => video.play(), { once: true });
        });
        video.muted = true; // Pastikan muted untuk autoplay
    }
});

function filterCategory(category) {
  const cards = document.querySelectorAll(".article-card");
  const items = document.querySelectorAll(".category-list li");

  items.forEach((i) => i.classList.remove("active"));
  event.target.classList.add("active");

  cards.forEach((card) => {
    if (category === "all" || card.dataset.category === category) {
      card.style.display = "flex";
    } else {
      card.style.display = "none";
    }
  });
}

function searchArticles() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  const cards = document.querySelectorAll(".article-card");

  cards.forEach((card) => {
    const text = card.innerText.toLowerCase();
    card.style.display = text.includes(input) ? "flex" : "none";
  });
}
