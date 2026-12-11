<?php
header("Content-type: application/vnd.ms-excel"); 
header("Content-Disposition: attachment; filename=estadistica.xls"); 

include("coneccion.php");
$conectar=coneccion();

//$cual=trim($_GET['dia']);
//$anio=date("Y");
$codigocarrera=$_GET["codigocarrera"];
$gestionacademica=$_GET["gestionacademica"];
$codigomodalidadcurso=$_GET["codigomodalidadcurso"];

	$sql="select nombrecarrera,nombremodalidadcurso from carreras c, modalidadescursos mc
	 where codigocarrera='$codigocarrera'
	 and codigomodalidadcurso='$codigomodalidadcurso'";

	$ejecutar=mssql_query($sql);
	$carrera=mssql_fetch_array($ejecutar);
	$nombrecarrera=$carrera[0];
	$nombremodalidadcurso=$carrera[1];

?>
<table width="100%">
    <tr><td colspan="6" align="center"><font size="+2" >UNIVERSIDAD MAYOR REAL Y PONTIFICIA DE SAN FRANCISCO XAVIER DE CHUQUISACA</font></td></tr>
    <tr><td align="center" colspan="6"><font size="+1" ><strong>ESTADISTICAS DE APROBADOS, REPROBADOS Y ABANDONOS</strong> </font></td></tr>
</table><br />
<strong>Carrera</strong>:<? echo $nombrecarrera; ?><br />
<strong>Gestion Academica</strong>:<? echo $gestionacademica; ?><br>
<strong>Modalidad Curso</strong>:<? echo $nombremodalidadcurso; ?><br />
<table border="1" cellpadding="0" cellspacing="0" width="100%" id="f1">
    <tr align="center" bgcolor="#CDDBEB">
        <td rowspan="2"><strong>No</strong></td>
        <td rowspan="2" ><strong>Asignatura</strong></td>
        <td rowspan="2"><strong>Curso</strong></td>
        <td rowspan="2"><strong>Grupo</strong></td>
        <td rowspan="2"><strong>Docente</strong></td>
        <td rowspan="2"><strong>Categoria</strong></td>
        <td colspan="12"><div align="center"><strong>Nro Alumnos </strong></div>  <div align="center"></div>  <div align="center"></div>  <div align="center"></div></td>
    </tr>
    <tr align="center" bgcolor="#CDDBEB">
        <td><strong>Prog Mas</strong></td>
        <td><strong>Prog Fem</strong></td>
        <td><strong>Prog</strong></td>
        <td><strong>Apr Mas</strong></td>
        <td><strong>Apr Fem</strong></td>
        <td><strong>Apr</strong></td>
        <td><strong>Rep Mas</strong></td>
        <td><strong>Rep Fem</strong></td>
        <td><strong>Rep</strong></td>
        <td><strong>Aba Mas</strong></td>
        <td><strong>Aba Fem</strong></td>
        <td><strong>Aba</strong></td>
    <?php
        $sql="select a.*,
        nombrecateoriaDocente=case codigocondicionlaboral  when 'DCS' THEN 'SUPLENTE'
        when 'TIT' THEN 'TITULAR'
        when 'DCF' THEN 'CONTRATO FIJO'
        when 'DCC' THEN 'CONTRATO CONTINUO'
        when 'inV' THEN 'INVITADO'
        ELSE 'AD-HONOREN O NO DECLARADO'
        END, codigocondicionlaboral        
        from Apr_Rep_aba_DocentesMateriaGrupo  a 
            left join [172.17.1.30].rrhh.dbo.vcargashorarias d on (a.codigocarrera=d.codigocarrera and a.idpersona collate modern_spanish_ci_as=d.idpersona
                                                                    and a.siglamateria collate modern_spanish_ci_as=d.siglamateria
                                                                    and a.Grupo collate modern_spanish_ci_as = d.Grupo and d.TipoGrupo='T')
        where a.codigocarrera='$codigocarrera' and a.gestionacademica='$gestionacademica' and a.codigomodalidadcurso='$codigomodalidadcurso'
        order by a.curso,a.siglamateria, a.grupo";
        //echo $sql;
        $datos=mssql_query($sql,coneccionestadisticas());
        $i=0;
        while($fdatos=mssql_fetch_array($datos)){
            echo "<tr><td align='center'>".++$i."</td>
                <td>$fdatos[NombreMateria]</td>
                <td align='center'>$fdatos[Curso]</td>
                <td align='center'>$fdatos[Grupo]</td>
                <td>$fdatos[NombreDocente]</td>
                <td>$fdatos[nombrecateoriaDocente]</td>
                <td align='center'>$fdatos[ProgramadosMas]</td>
                <td align='center'>$fdatos[ProgramadosFem]</td>
                <td align='center'>$fdatos[Programados]</td>
                <td align='center'>$fdatos[AprobadosMas]</td>
                <td align='center'>$fdatos[AprobadosFem]</td>
                <td align='center'>$fdatos[Aprobados]</td>
                <td align='center'>$fdatos[ReprobadosMas]</td>
                <td align='center'>$fdatos[ReprobadosFem]</td>
                <td align='center'>$fdatos[Reprobados]</td>
                <td align='center'>$fdatos[AbandonosMas]</td>
                <td align='center'>$fdatos[AbandonosFem]</td>
                <td align='center'>$fdatos[Abandonos]</td>
            </tr>";
        }
    ?>
</table>

<BR /><br /><br />
<? 
$hora=date("d/m/Y H:i:s");
echo "CopyRight � 2009 DTIC<br> Impreso en Fecha: $hora" 
?>