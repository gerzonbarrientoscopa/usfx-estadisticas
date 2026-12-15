/*
  Permisos de solo lectura y ejecución para la aplicación Yii2.

  Supuesto confirmado: Academica y Estadisticas están en la misma instancia SQL
  Server. Ejecutar todo el archivo con una cuenta DBA/sysadmin.

  Antes de ejecutar, configura @LoginName y @CrearLogin:
    @CrearLogin = 0: usar un login SQL Server existente.
    @CrearLogin = 1: crear el login si no existe; genera una contraseña aleatoria
                     y la muestra una sola vez. Si ya existe, no la cambia.
  Para logins Windows/AD, @CrearLogin debe ser 0 y el login debe existir.
  El mismo login se mapea como usuario en ambas bases.

  Solo concede SELECT y EXECUTE sobre objetos utilizados por Yii2. No asigna
  db_owner, db_datareader, db_datawriter ni permisos de escritura.
  Los objetos se asumen bajo el esquema dbo; se validan antes de conceder
  permisos en cada base.
*/

USE [master];
DECLARE @LoginName sysname = NULL;
DECLARE @CrearLogin bit = 0;
DECLARE @web_password nvarchar(28);
DECLARE @sql nvarchar(max);

IF NULLIF(LTRIM(RTRIM(@LoginName)), N'') IS NULL
BEGIN
    RAISERROR(N'Configura @LoginName con el login que recibirá los permisos.', 16, 1);
    RETURN;
END;

IF SUSER_ID(@LoginName) IS NULL
BEGIN
    IF @CrearLogin = 0
    BEGIN
        RAISERROR(N'El login indicado no existe. Créalo primero o establece @CrearLogin = 1.', 16, 1);
        RETURN;
    END;

    -- Incluye mayúscula, minúscula, número y símbolo para políticas comunes.
    SET @web_password = N'A7z!' +
        CONVERT(nvarchar(24), CONVERT(varchar(24), CRYPT_GEN_RANDOM(12), 2));

    SET @sql =
        N'CREATE LOGIN ' + QUOTENAME(@LoginName) + N' WITH PASSWORD = ' +
        QUOTENAME(@web_password, '''') +
        N', CHECK_POLICY = ON, CHECK_EXPIRATION = OFF;';
    EXEC sys.sp_executesql @sql;

    SELECT @LoginName AS SQLSERVER_USER,
           @web_password AS SQLSERVER_PASSWORD;
END
ELSE
BEGIN
    PRINT N'El login indicado ya existe; no se cambió ni se mostró su contraseña.';
END;

IF EXISTS (
    SELECT 1
    FROM sys.server_principals
    WHERE name = @LoginName
      AND is_disabled = 1
)
BEGIN
    RAISERROR(N'El login indicado está deshabilitado. Habilítalo antes de continuar.', 16, 1);
    RETURN;
END;

SET @sql = N'GRANT CONNECT SQL TO ' + QUOTENAME(@LoginName) + N';';
EXEC sys.sp_executesql @sql;

USE [Academica];

IF DB_NAME() <> N'Academica'
BEGIN
    RAISERROR(N'No se pudo seleccionar la base Academica en esta instancia.', 16, 1);
    RETURN;
END;

DECLARE @objetosAcademica TABLE (nombre nvarchar(256) NOT NULL);
INSERT INTO @objetosAcademica (nombre) VALUES
    (N'dbo.Carreras'),
    (N'dbo.CarrerasSedes'),
    (N'dbo.Sedes'),
    (N'dbo.Usuarios'),
    (N'dbo.Matriculas'),
    (N'dbo.Universitarios'),
    (N'dbo.ModalidadesAdmision'),
    (N'dbo.Personas'),
    (N'dbo.PersonasColegios'),
    (N'dbo.Colegios'),
    (N'dbo.CronogramaCursos'),
    (N'dbo.Departamentos'),
    (N'dbo.MatriculasCursos'),
    (N'dbo.Lugares'),
    (N'dbo.Provincias'),
    (N'dbo.PlanesEstudios'),
    (N'dbo.Programaciones'),
    (N'dbo.ModalidadesCursos'),
    (N'dbo.ConfiguracionesUsuariosCarreras'),
    (N'dbo.Facultades'),
    (N'dbo.PersonasTitulos'),
    (N'dbo.Egresados'),
    (N'dbo.Titulos'),
    (N'dbo.Pr_Resolucion'),
    (N'dbo.CronogramaAcademico'),
    (N'dbo.Calificaciones'),
    (N'dbo.obtenernombrecarrera'),
    (N'dbo.EST_MatriculadosPorTipoColegio'),
    (N'dbo.EST_MatriculadosPorProvincias'),
    (N'dbo.EST_MatriculadosTitulados'),
    (N'dbo.EST_MatriculadosPorDepatamentro'),
    (N'dbo.EST_NuevosFacultad'),
    (N'dbo.EST_Eficacia'),
    (N'dbo.EST_RelacionDocenteEstudiante'),
    (N'dbo.EST_NuevosTitulados'),
    (N'dbo.EST_DocentesEquivalentes'),
    (N'dbo.EST_AprobadoReprobadosAbandonosCarrera'),
    (N'dbo.sp_EstadisticaTituladosPorCarrera');

IF EXISTS (SELECT 1 FROM @objetosAcademica WHERE OBJECT_ID(nombre) IS NULL)
BEGIN
    SELECT nombre AS ObjetoNoEncontrado
    FROM @objetosAcademica
    WHERE OBJECT_ID(nombre) IS NULL;
    RAISERROR(N'Faltan objetos requeridos en Academica. No se aplicaron sus permisos.', 16, 1);
    RETURN;
END;

IF EXISTS (
    SELECT 1
    FROM sys.database_principals
    WHERE name = @LoginName
      AND (type NOT IN ('S', 'U', 'G') OR sid IS NULL OR sid <> SUSER_SID(@LoginName))
)
BEGIN
    RAISERROR(N'Ya existe un usuario con ese nombre en Academica, pero no corresponde al login indicado.', 16, 1);
    RETURN;
END;

IF DATABASE_PRINCIPAL_ID(N'rol_lectura_web_estadisticas') IS NULL
    CREATE ROLE [rol_lectura_web_estadisticas] AUTHORIZATION [dbo];

IF DATABASE_PRINCIPAL_ID(@LoginName) IS NULL
BEGIN
    SET @sql = N'CREATE USER ' + QUOTENAME(@LoginName) +
        N' FOR LOGIN ' + QUOTENAME(@LoginName) + N' WITH DEFAULT_SCHEMA = [dbo];';
    EXEC sys.sp_executesql @sql;
END;

IF NOT EXISTS (
    SELECT 1
    FROM sys.database_role_members AS drm
    INNER JOIN sys.database_principals AS role_principal
        ON role_principal.principal_id = drm.role_principal_id
    INNER JOIN sys.database_principals AS user_principal
        ON user_principal.principal_id = drm.member_principal_id
    WHERE role_principal.name = N'rol_lectura_web_estadisticas'
      AND user_principal.name = @LoginName
)
BEGIN
    SET @sql = N'ALTER ROLE [rol_lectura_web_estadisticas] ADD MEMBER ' +
        QUOTENAME(@LoginName) + N';';
    EXEC sys.sp_executesql @sql;
END;

GRANT CONNECT TO [rol_lectura_web_estadisticas];

GRANT SELECT ON OBJECT::[dbo].[Carreras] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[CarrerasSedes] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Sedes] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Usuarios] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Matriculas] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Universitarios] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[ModalidadesAdmision] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Personas] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[PersonasColegios] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Colegios] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[CronogramaCursos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Departamentos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[MatriculasCursos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Lugares] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Provincias] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[PlanesEstudios] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Programaciones] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[ModalidadesCursos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[ConfiguracionesUsuariosCarreras] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Facultades] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[PersonasTitulos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Egresados] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Titulos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Pr_Resolucion] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[CronogramaAcademico] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Calificaciones] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[obtenernombrecarrera] TO [rol_lectura_web_estadisticas];

GRANT EXECUTE ON OBJECT::[dbo].[EST_MatriculadosPorTipoColegio] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_MatriculadosPorProvincias] TO [rol_lectura_web_estadisticas];
-- La llamada de Yii2 también envía @codigoSede='0'; EXECUTE no sustituye ese parámetro requerido.
GRANT EXECUTE ON OBJECT::[dbo].[EST_MatriculadosTitulados] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_MatriculadosPorDepatamentro] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_NuevosFacultad] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_Eficacia] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_RelacionDocenteEstudiante] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_NuevosTitulados] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_DocentesEquivalentes] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[EST_AprobadoReprobadosAbandonosCarrera] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[sp_EstadisticaTituladosPorCarrera] TO [rol_lectura_web_estadisticas];
USE [Estadisticas];

IF DB_NAME() <> N'Estadisticas'
BEGIN
    RAISERROR(N'No se pudo seleccionar la base Estadisticas en esta instancia.', 16, 1);
    RETURN;
END;

DECLARE @objetosEstadisticas TABLE (nombre nvarchar(256) NOT NULL);
INSERT INTO @objetosEstadisticas (nombre) VALUES
    (N'dbo.Titulos'),
    (N'dbo.RegularesGestion'),
    (N'dbo.CantidadProgramadosAnualizado'),
    (N'dbo.CantidadProgramadosSemestralizado'),
    (N'dbo.ModalidadesCursos'),
    (N'dbo.Apr_Rep_aba_DocentesMateriaGrupo'),
    (N'dbo.RepetidasPorMateria'),
    (N'dbo.TituladosCarrera'),
    (N'dbo.MatriculaNuevosCarrera'),
    (N'dbo.MatriculaRegularesCarrera');

IF EXISTS (SELECT 1 FROM @objetosEstadisticas WHERE OBJECT_ID(nombre) IS NULL)
BEGIN
    SELECT nombre AS ObjetoNoEncontrado
    FROM @objetosEstadisticas
    WHERE OBJECT_ID(nombre) IS NULL;
    RAISERROR(N'Faltan objetos requeridos en Estadisticas. No se aplicaron sus permisos.', 16, 1);
    RETURN;
END;

IF EXISTS (
    SELECT 1
    FROM sys.database_principals
    WHERE name = @LoginName
      AND (type NOT IN ('S', 'U', 'G') OR sid IS NULL OR sid <> SUSER_SID(@LoginName))
)
BEGIN
    RAISERROR(N'Ya existe un usuario con ese nombre en Estadisticas, pero no corresponde al login indicado.', 16, 1);
    RETURN;
END;

IF DATABASE_PRINCIPAL_ID(N'rol_lectura_web_estadisticas') IS NULL
    CREATE ROLE [rol_lectura_web_estadisticas] AUTHORIZATION [dbo];

IF DATABASE_PRINCIPAL_ID(@LoginName) IS NULL
BEGIN
    SET @sql = N'CREATE USER ' + QUOTENAME(@LoginName) +
        N' FOR LOGIN ' + QUOTENAME(@LoginName) + N' WITH DEFAULT_SCHEMA = [dbo];';
    EXEC sys.sp_executesql @sql;
END;

IF NOT EXISTS (
    SELECT 1
    FROM sys.database_role_members AS drm
    INNER JOIN sys.database_principals AS role_principal
        ON role_principal.principal_id = drm.role_principal_id
    INNER JOIN sys.database_principals AS user_principal
        ON user_principal.principal_id = drm.member_principal_id
    WHERE role_principal.name = N'rol_lectura_web_estadisticas'
      AND user_principal.name = @LoginName
)
BEGIN
    SET @sql = N'ALTER ROLE [rol_lectura_web_estadisticas] ADD MEMBER ' +
        QUOTENAME(@LoginName) + N';';
    EXEC sys.sp_executesql @sql;
END;

GRANT CONNECT TO [rol_lectura_web_estadisticas];

GRANT SELECT ON OBJECT::[dbo].[Titulos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[RegularesGestion] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[CantidadProgramadosAnualizado] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[CantidadProgramadosSemestralizado] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[ModalidadesCursos] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[Apr_Rep_aba_DocentesMateriaGrupo] TO [rol_lectura_web_estadisticas];
GRANT SELECT ON OBJECT::[dbo].[RepetidasPorMateria] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[TituladosCarrera] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[MatriculaNuevosCarrera] TO [rol_lectura_web_estadisticas];
GRANT EXECUTE ON OBJECT::[dbo].[MatriculaRegularesCarrera] TO [rol_lectura_web_estadisticas];
/*
  Dependencia fuera de estas dos bases:
  CourseReportsController consulta [172.17.1.30].rrhh.dbo.vcargashorarias.
  El DBA debe verificar el mapeo del servidor vinculado y conceder SELECT a la
  identidad remota correspondiente en rrhh. Este script no modifica ese acceso.

  Los procedimientos podrían usar SQL dinámico o dependencias externas. Si
  aparece otro error tras aplicar estos permisos, revisar el objeto y conceder
  únicamente el permiso puntual que falte. Este script no retira roles ni
  permisos preexistentes del usuario.
*/
