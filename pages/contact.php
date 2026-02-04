<?php
$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $mensaje = htmlspecialchars(trim($_POST['mensaje']));
    
    // Validació
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $error_message = 'Si us plau, completa tots els camps';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Si us plau, introdueix un email vàlid';
    } else {
        // Enviar email
        $to = "gbrascof@iesperefontdevila.cat";
        $subject = "Missatge des de AgroJobs - " . $nombre;
        $body = "Nom: $nombre\nEmail: $email\n\nMissatge:\n$mensaje";
        $headers = "From: $email\r\nReply-To: $email";
        
        if (@mail($to, $subject, $body, $headers)) {
            $message_sent = true;
        } else {
            $error_message = 'Error en enviar el missatge. Torna-ho a provar.';
        }
    }
}
?>

<section class="contact-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Contacta'ns</h1>
            <p class="page-subtitle">
                Volem ajudar-te a trobar la feina perfecta o el talent ideal per a la teva empresa. 
                Escriu-nos i un expert et contactarà aviat.
            </p>
        </div>

        <?php if ($message_sent): ?>
            <div class="alert alert-success">
                ✓ Missatge enviat correctament. Et respondrem aviat!
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">
                ✗ <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="contact-grid">
            <div class="contact-info">
                <div class="info-card glass">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail w-6 h-6 text-primary">
                            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                    </div>
                    <h3 class="info-title">Email</h3>
                    <p class="info-text">gbrascof@iesperefontdevila.cat</p>
                </div>

                <div class="info-card glass">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone w-6 h-6 text-primary">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <h3 class="info-title">Telèfon</h3>
                    <p class="info-text">+34 900 123 456</p>
                </div>

                <div class="info-card glass">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin w-6 h-6 text-primary">
                            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h3 class="info-title">Ubicació</h3>
                    <p class="info-text">Gironella, Catalunya</p>
                </div>
            </div>

            <form method="post" class="contact-form glass">
                <div class="form-group">
                    <label for="nombre" class="form-label">Nom</label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        class="form-input" 
                        placeholder="El teu nom complet" 
                        required
                        value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="teu@email.cat" 
                        required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="mensaje" class="form-label">Missatge</label>
                    <textarea 
                        id="mensaje" 
                        name="mensaje" 
                        class="form-textarea" 
                        placeholder="Explica'ns com podem ajudar-te..." 
                        rows="5" 
                        required
                    ><?php echo isset($_POST['mensaje']) ? htmlspecialchars($_POST['mensaje']) : ''; ?></textarea>
                </div>

                <button type="submit" class="btn-hero btn-full">
                    Enviar missatge
                </button>
            </form>
        </div>
    </div>
</section>
