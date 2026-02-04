<?php
// pages/profile.php

// index.php ya ha iniciado la sesión y ha verificado que el usuario está logueado.

// Obtener los datos del perfil de la sesión.
$user_profile = $_SESSION['user'];
?>
<section class="profile-container" style="margin-top: 5rem; margin-bottom: 5rem;">
    <h2>Perfil de Usuario</h2>
    <p>Esta información ha sido obtenida de la red distribuida de forma segura.</p>

    <div class="profile-card">
        <div class="profile-avatar">
            <?php if (!empty($user_profile['avatar'])): ?>
                <img src="<?php echo htmlspecialchars($user_profile['avatar']); ?>" alt="Avatar de usuario">
            <?php else: ?>
                <img src="assets/img/logo.svg" alt="Avatar por defecto">
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h3><?php echo htmlspecialchars($user_profile['fullName']); ?></h3>
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($user_profile['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_profile['email']); ?></p>
        </div>
    </div>

    <a href="pages/logout.php" class="btn-secondary">Cerrar Sesión</a>
</section>
