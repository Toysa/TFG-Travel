<?php
require_once __DIR__ . '/core.php';

logout_user();
flash_set('Éxito', 'Has cerrado sesión correctamente.');
redirect(url_public('perfil.php'));