<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<META NAME="Estadisticas de la USFX" CONTENT="">
<link rel="stylesheet" href="style.css" type="text/css">
<!--[if IE]>
  <link rel="stylesheet" type="text/css" href="ie.css" />
<![endif]-->
<script language="javascript">
window.status='Universidad San Francisco Xavier en cifras';
</script>
</HEAD>
<body>
<div id="maincol">
<?php
include("ConectarseEstadisticas.php");
$link=ConectarseEstadisticas();
if (isset($_POST["carrera"])){$carrera=$_POST["carrera"];} else {$carrera=0;} 
?>
<h2> <strong> PROMEDIOS</strong></h2>
<?php 
$gestion='2025';
	echo "<form name='datos' method='post'>";
	
	$strSql="select distinct c.CodigoCarrera, NombreCortoCarrera 
		from Academica.dbo.Carreras c,Academica.dbo.CronogramaAcademico ca
		where  ca.codigocarrera=c.codigocarrera
		and gestionacademica in ('1/$gestion','2/$gestion','$gestion')
		and codigomodalidadcurso in ('na','ns')
		order by 2 ";
		
	$res=mssql_query($strSql,$link); 
	echo "Carrera: <select name='carrera' onChange='this.form.submit()' >";
		echo "<option value='--'>elija...</option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value='".$filas["CodigoCarrera"]."'";
			if (trim($filas["CodigoCarrera"])==$carrera){ echo " selected ";}
			echo ">".$filas["NombreCortoCarrera"]."</option>"; 
		}
		echo "</select>";
?>

<p>
<strong>PROMEDIOS - Gestion <?= $gestion; ?> <br>
<table border="1" width="40%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo'><b>Rango de promedios</b></td>
		<td align='center' class='fila_titulo'><b>Cantidad Universitarios</b></td>
	</tr>
<?php

	if ($carrera!=0):
			$strSql="Select Rango, Cantidad 
			from 
				(select 
				count(case when promedio between 90 and 100 then cu end) AS  [90-100],
				count(case when promedio between 80 and 89.9then cu end) AS [80-89],
				count(case when promedio between 70 and 79.9 then cu end) AS  [70-79],
				count(case when promedio between 60 and 69.9then cu end) AS [60-69],
				count(case when promedio between 51 and 59.9then cu end) AS [51-59],
				count(case when promedio <51 then cu end) AS  [<51],
				count(*) as Total
				from (
						select CodigoCarrera,cu, promedio=CAST(ROUND((fin+segunda+0.0)/(totalfinal+totalseg+0.0),0,1) AS tinyint)
						from 
							(select c.cu,codigocarrera, sum(isnull(notafinal,0)) fin, sum(isnull(notafinalsegunda,0)) segunda, totalfinal=count(*), 
							totalseg=count(case when notafinalsegunda is not null then c.cu end)
							from Academica.dbo.calificaciones c, 
								(select distinct cu from Academica.dbo.programaciones where gestionacademica in   ('1/$gestion','2/$gestion','$gestion')) p
							where codigoestadocalificacion not in ('C','E')
							and codigocarrera=$carrera
							and p.cu=c.cu
							group by c.cu,codigocarrera
							) as p
					) as a ) as a
			unpivot (Cantidad for rango in ([90-100],[80-89],[70-79],[60-69],[51-59],	[<51],[total])
			) as upivot";
			
			$res=mssql_query($strSql,$link); 
		while ($fresult=mssql_fetch_array($res))
		{// recorrido de los resultados
			echo "<tr>";
				echo "<td align='left'><font size=2 >" . $fresult["Rango"] . "</font></td>";
				echo "<td align='right'><font size=2 >" . $fresult["Cantidad"] . "</font></td>";
			echo "</tr>";
		}
		
		?>

		</table><br><br><br>
	<?php endif?>
<?php include('pie.php');?>
</div>
</body>
</html>