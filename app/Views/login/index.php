
<?php
$error = session()->getFlashdata('error');
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema de Consultas de la Encuesta Económica Anual - INEI">

    <title>.:DNCN-INEI:. Sistema de Consultas EEA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/login-eea.css') ?>">
</head>

<body>

    <main class="login-screen">

        <?php if (!empty($error)): ?>
            <div class="login-error" role="alert">
                <?= esc($error) ?>
            </div>
        <?php endif; ?>

        <form
            class="login-form"
            action="<?= site_url('login/valida') ?>"
            method="post"
            autocomplete="on"
        >

            <?= csrf_field() ?>

            <!-- Usuario -->
            <input
                class="login-input username"
                type="text"
                id="username"
                name="username"
                placeholder="Usuario"
                aria-label="Usuario"
                autocomplete="username"
                required
                autofocus
            >

            <!-- Contraseña -->
            <div class="password-field">

                <input
                    class="login-input password"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Contraseña"
                    aria-label="Contraseña"
                    autocomplete="current-password"
                    required
                >

                <!-- Ojo cerrado por defecto -->
                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword"
                    aria-label="Mostrar contraseña"
                    aria-pressed="false"
                    title="Mostrar contraseña"
                >
                    <svg id="eyeIcon" viewBox="0 0 24 24">
                        <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.5 10.5 0 0 1 12 5c5 0 8.5 4 9.5 7-.4 1.3-1.2 2.4-2.2 3.4M6.2 6.2C3.8 7.7 2.4 10 2 12c.5 2 4 7 10 7 1 0 2-.2 2.9-.5"/>
                    </svg>
                </button>

            </div>

            <!-- Ingresar -->
            <button class="login-submit" type="submit">
                Ingresar <span>➜</span>
            </button>

        </form>

    </main>

    <!-- Mostrar / ocultar contraseña -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            togglePassword.addEventListener('click', function () {

                const mostrar = password.type === 'password';

                password.type = mostrar ? 'text' : 'password';

                this.setAttribute('aria-pressed', mostrar);
                this.setAttribute(
                    'aria-label',
                    mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'
                );

                this.title = mostrar
                    ? 'Ocultar contraseña'
                    : 'Mostrar contraseña';

                if (mostrar) {
                    // Ojo abierto
                    eyeIcon.innerHTML = `
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    `;
                } else {
                    // Ojo cerrado
                    eyeIcon.innerHTML = `
                        <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.5 10.5 0 0 1 12 5c5 0 8.5 4 9.5 7-.4 1.3-1.2 2.4-2.2 3.4M6.2 6.2C3.8 7.7 2.4 10 2 12c.5 2 4 7 10 7 1 0 2-.2 2.9-.5"/>
                    `;
                }

            });
        });
    </script>

</body>
</html>
