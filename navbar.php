<!-- navbar.html – Reusable Navigation Component with proper multi‑page links -->
<nav id="mainNav" class="fixed top-0 left-0 w-full z-50 transition-all duration-500 bg-transparent py-5">
  <div class="container mx-auto px-6 lg:px-12 flex justify-between items-center">
    <div class="text-2xl lg:text-3xl font-bold tracking-tighter logo-text">
      <a href="index.php" class="flex items-center gap-1" aria-label="সিতারা বাংলা Home">
        <img src="images/logo.svg" alt="সিতারা বাংলা Logo" class="h-10 md:h-12 w-auto">
      </a>
    </div>
    <div class="hidden lg:flex space-x-9 text-sm font-medium uppercase tracking-wide">
      <a href="index.php" class="nav-link" data-page="home">Home</a>
      <a href="sitaraBangla.php" class="nav-link" data-page="sitaraBagla">Sitara Bangla</a>
      <a href="productions.php" class="nav-link">Productions</a>
      <a href="services.php" class="nav-link">Services</a>
      <a href="gallery.php" class="nav-link">Gallery</a>
      <a href="team.php" class="nav-link">Team</a>
      <a href="contact.php" class="nav-link">Contact</a>
    </div>
    <div class="flex items-center gap-5 text-white">
      <div class="hidden lg:flex gap-4">
        <i class="fab fa-instagram cursor-pointer hover:text-[#d60000] transition" aria-hidden="true"></i>
        <i class="fab fa-vimeo-v cursor-pointer hover:text-[#d60000] transition" aria-hidden="true"></i>
        <i class="fab fa-youtube cursor-pointer hover:text-[#d60000] transition" aria-hidden="true"></i>
      </div>
      <button id="menuToggle" class="lg:hidden text-2xl focus:outline-none z-50 relative" aria-label="Menu">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </div>
</nav>

<!-- MOBILE FULLSCREEN MENU OVERLAY (same structure with updated links) -->
<div id="mobileMenu" class="fixed inset-0 bg-black/95 backdrop-blur-xl z-[100] translate-x-full transition-transform duration-500 ease-in-out lg:hidden flex flex-col justify-center items-center">
  <button id="closeMenu" class="absolute top-8 right-8 text-3xl text-white" aria-label="Close menu">
    <i class="fas fa-times"></i>
  </button>
  <div class="flex flex-col items-center gap-8 text-2xl font-light tracking-wide">
    <a href="index.php" class="mobile-link">Home</a>
    <a href="about.php" class="mobile-link">About</a>
    <a href="productions.php" class="mobile-link">Productions</a>
    <a href="services.php" class="mobile-link">Services</a>
    <a href="gallery.php" class="mobile-link">Gallery</a>
    <a href="team.php" class="mobile-link">Team</a>
    <a href="contact.php" class="mobile-link">Contact</a>
    <div class="flex gap-6 text-2xl pt-6">
      <i class="fab fa-instagram" aria-hidden="true"></i>
      <i class="fab fa-vimeo-v" aria-hidden="true"></i>
      <i class="fab fa-youtube" aria-hidden="true"></i>
    </div>
  </div>
</div>