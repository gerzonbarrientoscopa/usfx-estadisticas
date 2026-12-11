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
<style>
.texto-pequeno-rojo {
    color: red;
	font-size: 0.6em;
}
</style>
</HEAD>
<body>
<div id="maincol">
<?php
extract($_POST);
//include("ConectarseEstadisticas.php");
//$link=ConectarseEstadisticas();
include("conexion.php");
$link=conexion();
?>
<h2> <strong>Seguimiento Titulados </strong></h2>
<?php 
	$strSql="select  distinct year(fechaemision) as  Gestion
			from personastitulos
			where year(fechaemision)>=2017 and year(fechaemision)<=year(getdate())
			order by year(fechaemision) 
			";
	$res=mssql_query($strSql,$link);
	echo "<form name='datos' method='post'>";
	echo "Gestion Ingreso: <select name='gestion' onChange='this.form.submit()' >";
	echo "<option value='--'>elija...</option>";
	  
	while ($filas=mssql_fetch_array($res)){
		echo "<option value=$filas[Gestion]";
		if (trim($filas["Gestion"])==$gestion){ echo " selected ";}
		echo ">$filas[Gestion]</option>";
	}
	echo "</select>";
	echo "</form>";
	$gestion =  isset($_POST['gestion'])?$_POST['gestion']:0;
	if ($gestion!=0)
		{
			$sql="Select egresados.NombreCarrera , TotalIngresos , [1],[2],[3],[4],[5],[6],[7],[8],[9],[10], 
			[1TITULADOS],[2TITULADOS],[3TITULADOS],[4TITULADOS],[5TITULADOS],[6TITULADOS],[7TITULADOS],[8TITULADOS],[9TITULADOS],[10TITULADOS]

				from
				(Select t.codigocarrera, t.codigosede, nombrecarrera = nombrecarrera+'('+nombresede+')', i.totalingresos, 
				isnull([1],0) as [1],
				isnull([2],0) as [2],
				isnull([3],0) as [3],
				isnull([4],0) as [4],
				isnull([5],0) as [5],
				isnull([6],0) as [6],
				isnull([7],0) as [7],
				isnull([8],0) as [8],
				isnull([9],0) as [9],
				isnull([10],0) as [10]
				from 
				(Select dbo.obtenernombrecarrera(u.codigocarrera)  nombrecarrera,u.codigoCarrera,u.codigoSede, 
					isnull(cast(case when len(e.gestionacademica)=4 then gestionacademica else substring(gestionacademica,3,4) end as int),0)-
					cast(case when len(gestioningreso)=4 then gestioningreso else substring(gestioningreso,3,4) end as int)cantidadAnios , count(*) Egresados
				from (select * from universitarios where gestioningreso like '%$gestion') as u left join egresados e
				on (u.cu=e.cu)
				where 
					isnull(cast(case when len(e.gestionacademica)=4 then gestionacademica else substring(gestionacademica,3,4) end as int),0)-
					cast(case when len(gestioningreso)=4 then gestioningreso else substring(gestioningreso,3,4) end as int)>0
				group by dbo.obtenernombrecarrera(u.codigocarrera),u.codigoCarrera, CodigoSede,
					isnull(cast(case when len(e.gestionacademica)=4 then gestionacademica else substring(gestionacademica,3,4) end as int),0)-
					cast(case when len(gestioningreso)=4 then gestioningreso else substring(gestioningreso,3,4) end as int)) as a
					pivot (max(egresados)  for cantidadAnios in ([1],[2],[3],[4],[5],[6],[7],[8],[9],[10])) as t , 
					(
						select u.CodigoCarrera,u.CodigoSede, count(*) totalingresos 
						from universitarios u, programaciones m
						where u.cu=m.cu and gestionacademica like'%$gestion' and 
						gestioningreso like '%$gestion'  and codigomodalidadcurso in ('Na','NS')
						and cursoActual=1
						group by u.codigocarrera, u.CodigoSede
					) as i,
					sedes s
				where t.CodigoCarrera=i.CodigoCarrera
				and t.CodigoSede=i.CodigoSede
				and s.CodigoSede=t.CodigoSede
				) as egresados,



				(Select codigocarrera, t.codigosede, nombrecarrera + '('+NombreSede+')' nombrecarrera,
				isnull([1],0) as [1TITULADOS],
				isnull([2],0)as [2TITULADOS],
				isnull([3],0) as [3TITULADOS],
				isnull([4],0) as [4TITULADOS],
				isnull([5],0) as [5TITULADOS],
				isnull([6],0) as [6TITULADOS],
				isnull([7],0) as [7TITULADOS],
				isnull([8],0) as [8TITULADOS],
				isnull([9],0) as [9TITULADOS],
				isnull([10],0) as [10TITULADOS]
				from 
				(Select dbo.obtenernombrecarrera(u.codigocarrera) nombrecarrera,u.codigoCarrera,codigosede,
				gestiontitulacion-
				cast(case when len(gestioningreso)=4 then gestioningreso else substring(gestioningreso,3,4) end as int)cantidadAnios , count(*) titulados

				from (select * from universitarios where gestioningreso like '%$gestion') as u 
					left join (Select CUPersonaTitulo as cu, year(Fechaemision) gestiontitulacion
								from personastitulos e, titulos t, Pr_Resolucion re
								where e.IdTitulo= t.IdTitulo
								and t.tipotitulo ='DiplomaAcademico'
								 and re.CodigoCarrera = substring(e.cupersonatitulo,1,charindex('-',cupersonatitulo)-1)
								AND re.IdPersona = e.IdPersona
								AND re.IdTitulo = e.IdTitulo
								and year(fechaemision)>='$gestion' and year(fechaemision)<=year(getdate())
								) as b
				on (u.cu=b.cu)
				where 
				gestiontitulacion-
				cast(case when len(gestioningreso)=4 then gestioningreso else substring(gestioningreso,3,4) end as int)>0
				group by dbo.obtenernombrecarrera(u.codigocarrera),u.codigoCarrera,CodigoSede, 
				gestiontitulacion-cast(case when len(gestioningreso)=4 then gestioningreso else substring(gestioningreso,3,4) end as int)) as a
				pivot (max(titulados)  for cantidadAnios in ([1],[2],[3],[4],[5],[6],[7],[8],[9],[10])) as t ,
				sedes s
				where s.CodigoSede=t.codigosede
				) AS TITULADOS
				WHERE EGRESADOS.CODIGOCARRERA=TITULADOS.CODIGOCARRERA
				AND EGRESADOS.CODIGOSEDE=TITULADOS.CodigoSede
				order by nombreCarrera
				";
	
			$resultado=mssql_query($sql,$link) or  die("<b style='color:red'>No se ha podido completar la consulta:</b> ".mssql_get_last_message());
  			
  			
		?>
		


			<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
			<tr>
				<td align='center' class='fila_titulo' rowspan=3><b>Carrera</b></td>
				<td align='center' class='fila_titulo' rowspan=3><b>Matriculados <br>Nuevos<br><?=$gestion?></b></td>
				<td align='center' class='fila_titulo '  colspan=20><b>A&ntilde;os </b></td>
			</tr>
			
				<td align='center' class='fila_titulo' colspan=2><b>1</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>2</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>3</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>4</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>5</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>6</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>7</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>8</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>9</b></td>
				<td align='center' class='fila_titulo' colspan=2><b>10</b></td>
			</tr>
			<tr>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>
				<td align='center' class='fila_titulo'><b>EGR.</b></td>
				<td align='center' class='fila_titulo'><b>TIT.</b></td>

				
			</tr>
			<?php 
			
			while ($filas=mssql_fetch_array($resultado)){
				//var_dump('<br><br>',$filas);
				echo "<tr>";			
				echo "
					<td>".$filas['NombreCarrera']."</td>
					<td>".$filas['TotalIngresos']."</td>
					<td>".$filas[1]."</td>	
					<td>".$filas['1TITULADOS']."</td>
					<td>".$filas['2']."</td>	
					<td>".$filas['2TITULADOS']."</td>						
					<td>".$filas['3']."</td>
					<td>".$filas['3TITULADOS']."</td>
					<td>".$filas['4']."</td>
					<td>".$filas['4TITULADOS']."</td>
					<td>".$filas['5']."</td>
					<td>".$filas['5TITULADOS']."</td>
					<td>".$filas['6']."</td>
					<td>".$filas['6TITULADOS']."</td>
					<td>".$filas['7']."</td>
					<td>".$filas['7TITULADOS']."</td>
					<td>".$filas['8']."</td>
					<td>".$filas['8TITULADOS']."</td>
					<td>".$filas['9']."</td>
					<td>".$filas['9TITULADOS']."</td>
					<td>".$filas['10']."</td>
				<td>".$filas['10TITULADOS']."</td>";
							echo "</tr>";
			}
			?>
			</table>
			<?php	
			}
		

?>
<?php 
include('pie.php');?>
</div>
</body>
</html>

