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
<h2> <strong>TITULADOS POR MODALIDAD DE EGRESO </strong></h2>
<?php 
	$strSql="select  distinct year(fechaemision) as  Gestion
			from personastitulos
			where year(fechaemision)>=2020 and year(fechaemision)<=year(getdate())
			order by year(fechaemision) desc
			";
	$res=mssql_query($strSql,$link);
	echo "<form name='datos' method='post'>";
	echo "Gestion: <select name='gestion' onChange='this.form.submit()' >";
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
			$sql="EXEC sp_EstadisticaTituladosPorCarrera '$gestion'";
			 
			$resultado=mssql_query($sql,$link) or  die("<b style='color:red'>No se ha podido completar la consulta:</b> ".mssql_get_last_message());
  			$arr=mssql_fetch_assoc($resultado);
  			$i=0;
			$tiposEgreso='';
			foreach($arr as $indice=>$valor)
			{
				
					$tiposEgreso.=",'".$indice."'";
			}
			
			$sql = "select * from modalidadescursos where codigomodalidadcurso in (".substr ($tiposEgreso,1,strlen($tiposEgreso)).")";
			$modalidadesCursos=mssql_query($sql,$link) or  die("<b style='color:red'>No se ha podido completar la consulta:</b> ".mssql_get_last_message());
			?>
			<fieldset>
			<legend> Descripcion Modalidad			</legend>
			<?php 
			
			while ($filas=mssql_fetch_array($modalidadesCursos)){
				echo "<small class ='texto-pequeno-rojo'>".$filas['CodigoModalidadCurso']."</small>:<small style='font-size: 0.6em;'>".$filas['NombreModalidadCurso']."</small>; ";

				}
				
			?>
			</fieldset>


			<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
			<!-- Cabeceras -->
			
			<?php 
			echo "<tr>";
			foreach($arr as $indice=>$valor)
			{
				echo "<td align='center' class='fila_titulo'><b>$indice</b></td>";
				$i++;
			}
			echo "</tr>";
			// cuerpo de la tabla
			$n= mssql_num_fields($resultado) ; // numero de columnas
  			mssql_data_seek($resultado,0);
  			while ($fresult=mssql_fetch_array($resultado))
  			{// recorrido de los resultados
				echo "<tr>";
				for ($i=0;$i<=$n-1;$i++)
				{
					
					$dato =  (empty($fresult[$i]))?0:$fresult[$i];
					echo "<td align='left'><font size=2 >".$dato."</font></td>";
					if ($i > 0){
						$Total[$i]=$Total[$i]+$fresult[$i];
					}
				}
    			echo "</tr>";
			}
			//totales
			echo "<tr>";
			for ($i=0;$i<=$n-1;$i++)
			{
				if ($i==0){
					echo "<td align='center'><b>Total</b></td>";
				}
				else {
					echo "<td align='center'><b>".$Total[$i]."</b></td>";
				}
			}
  			echo "</tr>";
  		
  
  	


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
