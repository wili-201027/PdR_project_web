<?php
// pages/login.php

// This file is included by index.php, so session_start() is already called.

// Si el usuario ya está logueado, redirigir al perfil
if (isset($_SESSION['user'])) {
    header('Location: index.php?page=profile');
    exit;
}
?>
<section class="login-container" style="margin-top: 5rem; margin-bottom: 5rem;">
    <h2>Acceso de Usuario</h2>
    <p>Introduce tus credenciales para acceder a la red distribuida.</p>

    <div id="error-banner" class="error-banner" style="display: none;">
        <p id="error-message"></p>
    </div>

    <form id="login-form" class="login-form">
        <div class="form-group">
            <label for="username">Nombre de Usuario</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-primary">Acceder</button>
    </form>
</section>

<script>
    document.getElementById('login-form').addEventListener('submit', function(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const errorBanner = document.getElementById('error-banner');
        const errorMessage = document.getElementById('error-message');

        errorBanner.style.display = 'none';

        fetch('pages/api/auth.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('La respuesta de la red no fue correcta.');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Redirigir usando el router principal
                window.location.href = 'index.php?page=profile';
            } else {
                errorMessage.textContent = data.error || 'Ha ocurrido un error inesperado.';
                errorBanner.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error en la petición de login:', error);
            errorMessage.textContent = 'No se pudo conectar con el servidor. Inténtalo más tarde.';
            errorBanner.style.display = 'block';
        });
    });
</script>
