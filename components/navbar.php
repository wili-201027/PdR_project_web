<nav class="navbar">
    <div class="container">
        <a href="?page=home" class="logo">
            <div class="logo-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-leaf w-6 h-6 text-white">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </div>
            <span class="logo-text">AgroJobs</span>
        </a>
        
        <button class="mobile-toggle" onclick="toggleMobileMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <div class="nav-links" id="navLinks">
            <a href="?page=home" class="nav-link <?php echo $page === 'home' ? 'active' : ''; ?>">Inici</a>
            <a href="?page=about" class="nav-link <?php echo $page === 'about' ? 'active' : ''; ?>">Empresa</a>
            <a href="?page=download" class="nav-link <?php echo $page === 'download' ? 'active' : ''; ?>">Descarregar</a>
            <a href="?page=contact" class="nav-link <?php echo $page === 'contact' ? 'active' : ''; ?>">Contacte</a>

            <?php if (isset($_SESSION['user'])): ?>
                <a href="?page=profile" class="nav-link <?php echo $page === 'profile' ? 'active' : ''; ?>">Perfil</a>
                <a href="pages/logout.php" class="nav-link">Tancar sessió</a>
            <?php else: ?>
                <a href="?page=login" class="btn-nav">Iniciar sessió</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    const navLinks = document.getElementById('navLinks');
    navLinks.classList.toggle('active');
}
</script>
