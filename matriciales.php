<?php
session_start();
include ("coneccion.php");
$conectar=coneccion();
if ($_SESSION['codusuario']!=''){
		$sql="
		SELECT distinct  f.CodigoFacultad, NombreFacultad, 
				CodigoModalidadCurso=CASE WHEN CodigoSistema='A' THEN 'NA'
										  WHEN CodigoSistema='S' THEN 'NS'
										  ELSE '' 
									END,
				NombreSistema= CASE WHEN CodigoSistema='A' THEN 'Carreras Anualizadas'
									WHEN CodigoSistema='S' THEN 'Carreras Semestralizadas'
									ELSE '' 
								END
FROM carreras c, ConfiguracionesUsuariosCarreras cu, facultades f, PlanesEstudios p
		WHERE c.codigocarrera=cu.codigocarrera
			AND cu.codigousuario='".$_SESSION['codusuario']."'
			AND f.CodigoFacultad=c.CodigoFacultad
			AND p.codigocarrera=c.CodigoCarrera
			AND CodigoEstadoPlanEstudios='v'";
}
else
{
	$sql="SELECT distinct  f.CodigoFacultad, NombreFacultad,
				CodigoModalidadCurso=CASE WHEN CodigoSistema='A' THEN 'NA'
										  WHEN CodigoSistema='S' THEN 'NS'
										  ELSE '' 
									END,
				NombreSistema= CASE WHEN CodigoSistema='A' THEN 'Carreras Anualizadas'
									WHEN CodigoSistema='S' THEN 'Carreras Semestralizadas'
									ELSE '' 
								END
				
		FROM carreras c,  facultades f, PlanesEstudios p
		WHERE  f.CodigoFacultad=c.CodigoFacultad
			AND p.codigocarrera=c.CodigoCarrera
			AND CodigoEstadoPlanEstudios='v'
			AND c.CodigoEstadoCarrera='V'
		";
}

$facultad=mssql_query($sql);	
if (isset($_POST['modalidad']))		$modalidad=$_POST['modalidad'];else	$modalidad='-';
if (isset($_POST['codigofacultad']))$codigofacultad=$_POST['codigofacultad'];else	$codigofacultad='-';
if (isset($_POST['codigocarrera']))	$codigocarrera=$_POST['codigocarrera'];else	$codigocarrera='-';
if (isset($_POST['semestre']))		$semestre=$_POST['semestre'];else	$semestre='-';
if (isset($_POST['siglamateria']))  $siglamateria=$_POST['siglamateria']; else	$siglamateria='-';
		
if ($modalidad!='-'){
	
	if ($modalidad=='NA')
		$tabla='CantidadProgramadosAnualizado';
	else
		$tabla='CantidadProgramadosSemestralizado';
	
		$sql="SELECT distinct siglamateria, nombremateria 
				FROM ".$tabla." as pr, academica.dbo.carreras c
				WHERE pr.CodigoCarrera=c.codigocarrera
					AND c.codigofacultad='$codigofacultad' 
				ORDER BY siglamateria,nombreMateria ";
		
		//echo $sql;
		$materias=mssql_query($sql,coneccionestadisticas());
}
	
if ($siglamateria!='-')
{
		$sql="
		SELECT nombrecarrera,pr.* 
		FROM $tabla as pr	, academica.dbo.carreras c
		WHERE pr.CodigoCarrera=c.codigocarrera
		AND c.codigofacultad='$codigofacultad'
		AND siglamateria='$siglamateria' 
		ORDER BY siglamateria,nombreMateria 
		
		
		";
		//echo $sql;
		$estadisticasMateria=mssql_query($sql,coneccionestadisticas());
		
	}
	
	
?>
<!doctype html public "-//W3C//DTD HTML 4.0 //EN"> 
<html>
<head>
<link rel="stylesheet" href="style.css" type="text/css">
<!--[if IE]>
  <link rel="stylesheet" type="text/css" href="ie.css" />
<![endif]-->
<!-- script src='jquery-1.1.4.js'></script -->  
</head>
<div id="maincol">
<form name='validacion' action='' method='post'>
Facultad: <select name='codigofacultad' onchange="this.form.submit();">
		  <option value='-'>-</option>
		  <?php
		  $nombrefacu='';
		  while ($ffacultad=mssql_fetch_array($facultad))
		  {
		  	if ($nombrefacu!=$ffacultad[0])
		  	{
			  	echo "<option value='".$ffacultad[0]."'";
			  	if ($ffacultad['0']== $codigofacultad)
			  		echo " selected ";
			  	echo ">$ffacultad[1] </option>";
		  	}
		  	$nombrefacu=$ffacultad[0];
		  }
		  ?>
	  </select><br>
Tipo Carreras:
	<select name='modalidad' onchange="this.form.submit();">
		  <option value='-'>-</option>
		  <?php
		  
		  mssql_data_seek($facultad, 0);
		   while ($ffacultad=mssql_fetch_array($facultad))
		  {
		  	if ($codigofacultad==$ffacultad[0])
		  	{
			  	echo "<option value='".$ffacultad[2]."'";
			  	if ($ffacultad['2']== $modalidad)
			  		echo " selected ";
			  	echo ">$ffacultad[3] </option>";
		  	}
		  	
		  }
		  ?>
	  </select><br>

Semestre: 1 <input type="radio" name='semestre' value=1 <?php if ($semestre==1) echo "checked";?> onclick="this.form.submit();"> 
		2 <input type="radio" name='semestre' value=2 <?php if ($semestre==2) echo "checked";?> onclick="this.form.submit();">
<br>
Materia: 
	<select name='siglamateria'	onchange="this.form.submit();">
		<option value='-'>-</option>
		<?php
		if (isset($materias))
		{
			while ($fmaterias=mssql_fetch_array($materias))
			{
				echo "<option value='".$fmaterias[0]."'";
				if ($siglamateria==$fmaterias[0])
				echo " selected ";
				echo ">$fmaterias[0]-$fmaterias[1] </option>";
			}
		}

		?>
	</select> <font color='red' siz=2>* esta sigla es la que se buscara en toda la facultad</font>
</form>

<?php 




//print_r($festadisticasMateria);
if (isset($estadisticasMateria))
{
	$totalColumnas=mssql_num_fields($estadisticasMateria);
	echo "<B><center></center></B>";
	echo "<table  id='tablacarreras' border=1 cellspacing=0 cellpadding=0 >";
	/*titulos*/
	echo "
	<tr class='fila_titulo' align='center'>
			<td><b>Nombre Carrera</b></td>
			<td><b>Nombre Materia</b></td>
			<td><b>Sigla Materia</b></td>
			<td><b>Plan Estudios</b></td>
    ";
	if ($modalidad=='NA')
		$camposdesde=$totalColumnas-5;
	if ($modalidad=='NS')
		$camposdesde=$totalColumnas-10;
		
	for ($i=$camposdesde;$i<=$totalColumnas-1;$i++)
	{
		$columna=mssql_field_name($estadisticasMateria,$i);
		if ((((strlen($columna)==6)&&(substr($columna, 0,1)==$semestre)))||(strlen($columna)==4))
		{
			echo "<td><b>".$columna."</b></td>";		
		}
	}
	echo "<tr>";
	// inicializamos totales
	for ($i=$camposdesde;$i<=$totalColumnas-1;$i++)
	{
				$totales[$i]=0;		
	}
	
	while ($festadisticasMateria=mssql_fetch_array($estadisticasMateria))
	{
		$mostrar='';
		$suma=0;
		for ($i=$camposdesde;$i<=$totalColumnas-1;$i++)
		{
			$columna=mssql_field_name($estadisticasMateria,$i);
			if ((((strlen($columna)==6)&&(substr($columna, 0,1)==$semestre)))||(strlen($columna)==4))
			{
				if (empty($festadisticasMateria[$columna]))
					$mostrar.= "<td>0</td>";
				else
					$mostrar.= "<td>".$festadisticasMateria[$columna]."</td>";
				
				$suma+=$festadisticasMateria[$columna];
				$totales[$i]=$totales[$i]+$festadisticasMateria[$columna];		
			}
		}
		if ($suma!=0)
		{
			echo "<tr>
			<td>".$festadisticasMateria['nombrecarrera']."</td>
			<td>".$festadisticasMateria['nombremateria']."</td>
			<td>".$festadisticasMateria['siglamateria']."</td>
			<td>".$festadisticasMateria['numeroplanestudios']."</td>";
			echo $mostrar;
			echo"</tr>";
		}
	}
	echo "
	<tr id='resultados' bgcolor='yellow' >
	<td colspan=4><b>TOTALES</b></td>";
	for ($i=$camposdesde;$i<=$totalColumnas-1;$i++)
		{
			$columna=mssql_field_name($estadisticasMateria,$i);
			if ((((strlen($columna)==6)&&(substr($columna, 0,1)==$semestre)))||(strlen($columna)==4))
			{
				echo "<td>".$totales[$i]."</td>"		;
			}
		}
	
	echo "</tr>";
	
	echo "</table>";
	
}

?>
<br> <br>
</div>
<center><font size=1><b>Copyright © DTIC USFX</b></font></center>
 
</body>
</html>




