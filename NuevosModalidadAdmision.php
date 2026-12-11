<?
session_start();
include ("coneccion.php");
	$conectar=coneccion();
	if ($_SESSION['codusuario']!='')
	{
		$sql="Select * 
				from carreras c, ConfiguracionesUsuariosCarreras cu
				where c.codigocarrera=cu.codigocarrera
				and codigousuario='".$_SESSION['codusuario']."'";
	}
	else
	{
		$sql="Select * from carreras c where codigoestadocarrera='v' order by nombrecarrera";
	}
	$carreras=mssql_query($sql);
	
	include("ConectarseEstadisticas.php");
	$link=ConectarseEstadisticas();
	
	
if (isset($_POST['codigocarrera'])) $codigocarrera=$_POST['codigocarrera']; else $codigocarrera='';	
if (isset($_POST['semestre'])) $semestre=$_POST['semestre']; else $semestre='';
	
	if (isset($_POST['accion']) && $codigocarrera!='0')
	{
		$sql="exec obtenerEstadisticasModalidadesADmision '$codigocarrera','$semestre'";
		//echo $sql;
		$estadisticaModalidad=mssql_query($sql);
	}


?>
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
<h2> <strong>
ESTADISTICAS POR MODALIDADES DE  ADMISION ULTIMAS 5 GESTIONES
</strong></h2>

<body>
<div id="maincol">
<form name="carreras" method="post">
<table width="100%" cellpadding="0" cellspacing="5" align="left" border="0">
  <tr>
    <td width="22%"><strong>Carrera:</strong></td>
    <td><select name="codigocarrera" >
      <option value="0" selected >Elegir Carrera.. </option>
      <? 
      
      $nombrecarrera='';
      while ($fcarreras=mssql_fetch_array($carreras))
			{
				echo "<option value='".$fcarreras['CodigoCarrera']."'";
					if ($codigocarrera==$fcarreras['CodigoCarrera'])
					{
						echo "selected";
						$nombrecarrera=$fcarreras['NombreCortoCarrera'];
					}
				
				echo ">".$fcarreras['NombreCortoCarrera']."</option>";
			}
		?>
    </select></td></tr>
    <tr><TD><strong>Semestre:</strong>  <input type='radio' name='semestre'  value='1' 
    <?php  if ($semestre==1) echo "checked"; ?>
    
    >1   <input type='radio' name='semestre' value='2'
    <?php  if ($semestre==2) echo "checked"; ?>
    >2 </TD></tr>
	<tr><td> <input type="submit" name="accion" value="Procesar Datos" /></td></tr>
  </tr>
</table>

</form>



<?php
$tablapdf='';
$tabla='';
if (!isset($estadisticaModalidad))$estadisticaModalidad=false;
if ($estadisticaModalidad!=false)
{
	if (mssql_num_rows($estadisticaModalidad)>0 )
	{
	  
		$tabla.= "<table width=\"100%\" bgcolor=\"#FFFFFF\" align=\"center\"  border=\"1\" bordercolor=\"#666666\" cellpadding=\"2\" cellspacing=\"0\">";
		$tablapdf.= "<table width=\"100%\" border=\"1\" bordercolor=\"#666666\">";
		$tablapdf.= "<tr>";
	  $arr=mssql_fetch_assoc($estadisticaModalidad);
	  $n= mssql_num_fields($estadisticaModalidad);
	  $porcentaje=80/$n;
	  foreach($arr as $indice=>$valor)
	  {
	  		if ($indice!='nivel')
	  		{
			  $tabla.= "<td align=\"center\" class='fila_titulo' ><b>	  $indice</b></td>";
			  if ($indice=='Modalidad Admision')
			  	$tablapdf.= "<td align=\"center\" width=\"20%\" style=\"background-color:#E6E6E6;\">$indice</td>";
			  else
			  	$tablapdf.= "<td align=\"center\" width=\"".$porcentaje."%\" style=\"background-color:#E6E6E6;\">$indice</td>";
			  
	  		}
		}
	  
	  $tabla.=  "</tr>";
	  $tablapdf.= "</tr>";
	  
	  
	  //$tablapdf.= "<tr><td colspan=\"".$n-1."\" >ADMITIDOS POR DIFERENTES MODALIDADES </td></tr>";
	  
	   ; // numero de columnas
	  //print $n;
		mssql_data_seek($estadisticaModalidad,0);
	$filas=0;
	$color="style='background-color:#E6E6E6;'";
	$colorpdf="style=\"background-color:#E6E6E6;\"";
	  while ($fresult=mssql_fetch_array($estadisticaModalidad))
	  {// recorrido de los resultados
	  	//print_r($fresult);
		$tabla.=  "<tr>";
		$tablapdf.= "<tr>";
		$filas++;
		for ($i=1;$i<=$n-1;$i++)
		{
			if ($filas!=1)
			{
					$color='';
					$colorpdf='';
			}
			$tabla.= "<td align=\"left\" $color><font size=\"2\" $color>".$fresult[$i]."</font></td>";
			
			if ($i==1)
					$tablapdf.= "<td align=\"center\" width=\"20%\" $colorpdf>".$fresult[$i]."</td>";
			else 
					$tablapdf.= "<td align=\"center\" width=\"".$porcentaje."%\" $colorpdf>".$fresult[$i]."</td>";
		}
		$tabla.= "</tr>";
		$tablapdf.= "</tr>";
		
	  }
	
	
		$tabla.= "</table>";
		$tablapdf.= "</table>";
		$encabezado='';
		$encabezado.= "<table width=\"100%\"  align=\"center \"><tr><td>UNIVERSIDAD MAYOR, REAL Y PONTIFICIA DE SAN FRANCISCO XAVIER DE CHUQUISACA</td></tr></table>";
		$encabezado.="<table width=\"100%\">
	<tr><td  colspan=\"2\" align=\"center\"><font size=\"15\" width=\"100%\"><strong>ESTADISTICAS POR MODALIDAD ADMISION ULTIMAS 5 GESTIONES</strong></font></td></tr>
	<tr><td width=\"8%\" ><b>Carrera:</b></td><td width=\"90%\" align=\"left \" >".$nombrecarrera."</td></tr>
	<tr><td width=\"8%\"><b>Semestre:</b></td><td width=\"90%\" align=\"left \" >".$semestre."</td></tr>
	</table>
	";
	
	$datos=urlencode($encabezado."<br>".$tablapdf);
	echo "<br>";
	echo "<table><tr><td>";
	echo "<form method='post' action='NuevosModalidadAdmision_pdf.php' target='_blank'>";
	echo "<input type='hidden' name='datos' value='$datos'>";
	echo "<input type=image src='images/icon_pdf.gif' width='25' height='25'>";
	echo "</form></td>";
	echo "<td><form method='post' action='NuevosModalidadAdmision_XLS.php' target='_blank'>";
	echo "<input type='hidden' name='datos' value='$datos'>";
	echo "<input type=image src='images/excel.gif' width='25' height='25'>";
	echo "</form></td></tr>";	
	//echo "<a href='NuevosModalidadAdmision_pdf.php?datos=$datos' target='_blank'><img src='images/icon_pdf.gif' alt='&gt;' width='16' border='0' height='16'>PDF</a>";
	//echo "<a href='NuevosModalidadAdmision_XLS.php?datos=$datos' target='_blank'><img src='images/excel.gif' alt='&gt;' width='16' border='0' height='16'>XLS</a>";
	echo $tabla;
	
	
	}


}

?>

<? include('pie.php');?>
</div>
</body>
</html>
