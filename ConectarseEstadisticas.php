<?php

/**
 * Conexión heredada retirada: el portal activo usa Yii2 y PDO_SQLSRV.
 *
 * @throws RuntimeException
 */
function ConectarseEstadisticas()
{
    throw new RuntimeException('La conexión PHP heredada fue deshabilitada; use el portal Yii2.');
}
