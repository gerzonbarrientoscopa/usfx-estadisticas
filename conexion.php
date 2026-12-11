<?php

/**
 * Conexión heredada retirada: el portal activo usa Yii2 y PDO_SQLSRV.
 *
 * @throws RuntimeException
 */
function conexion()
{
    throw new RuntimeException('La conexión PHP heredada fue deshabilitada; use el portal Yii2.');
}

function cerrar($connection = null)
{
    if ($connection !== null && function_exists('mssql_close')) {
        return mssql_close($connection);
    }
    return true;
}
