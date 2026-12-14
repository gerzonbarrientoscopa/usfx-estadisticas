<?php

/** @var yii\web\View $this */
/** @var bool $denied */
/** @var bool $serviceUnavailable */

use yii\helpers\Html;

$this->title = 'Ingreso';
$denied = $denied ?? false;
$serviceUnavailable = $serviceUnavailable ?? false;
?>
<section class="portal-content portal-login">
    <h2>Ingreso</h2>
    <?php if ($serviceUnavailable): ?>
        <p class="portal-message portal-message-error" role="alert">
            El servicio de autenticación no está disponible. Intente nuevamente más tarde.
        </p>
    <?php elseif ($denied): ?>
        <p class="portal-message portal-message-error" role="alert">
            <strong>Acceso denegado.</strong><br>
            Consulte con el Administrador de Base de Datos.
        </p>
    <?php else: ?>
        <p class="portal-message">
            Ingrese desde la plataforma institucional para acceder al portal.
        </p>
    <?php endif; ?>
</section>
