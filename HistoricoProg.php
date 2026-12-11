<?
session_start();
include ("coneccion.php");
	$conectar=coneccion();
	if ($_SESSION['codusuario']!='')
	{
		$sql="Select * from carreras c, ConfiguracionesUsuariosCarreras cu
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
	if (isset($_POST[codigocarrera]))
	{
		$sql="select * from CantidadProgramadosAnualizado where codigocarrera='$_POST[codigocarrera]' order by curso, siglamateria";
			$programadosAnualizado=mssql_query($sql,coneccionestadisticas());
 		$sql="select * from CantidadProgramadosSemestralizado where codigocarrera='$_POST[codigocarrera]'  order by curso, siglamateria";
			$programadosSemestralizado=mssql_query($sql,$link);
			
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
Historial de programaciones
</strong></h2>

<body>
<div id="maincol">
<form name="carreras" method="post">
<table width="70%" cellpadding="0" cellspacing="5" align="left" border="0">
  <tr>
    <td width="22%"><strong>Carrera:</strong></td>
    <td><select name="codigocarrera" >
      <option value="0" selected >Elegir Carrera.. </option>
      <? while ($fcarreras=mssql_fetch_array($carreras))
			{
				echo "<option value=$fcarreras[CodigoCarrera] ";
					if ($_POST[codigocarrera]==$fcarreras[CodigoCarrera])
						echo "selected";
					
				
				echo ">$fcarreras[NombreCortoCarrera]</option>";
			}
		?>
    </select></td>
	<td> <input type="submit" name="accion" value="Procesar Datos" /></td>
  </tr>
</table>

</form>



<? 

if ($programadosAnualizado!=false)
{
	if (mssql_num_rows($programadosAnualizado)>0 )
	{
	  echo "<table width='95%' bgcolor='#FFFFFF' align='center'  border='1' bordercolor='#666666' cellpadding='2' cellspacing='0'>";
	  $arr=mssql_fetch_assoc($programadosAnualizado);
	  foreach($arr as $indice=>$valor)
	  {
		$titulo='';
		if ($indice!='Codigocarrera')
		{
			if 	($indice=='curso') $indice='Curso';
			if 	($indice=='siglamateria') $indice='Sigla';
			if 	($indice=='nombremateria') $indice='Nombre Materia';
			if 	($indice=='numeroplanestudios') $indice='NPE';
		  echo "<td align='center' class='fila_titulo'><b>	  $indice</b></td>";
		}
	  }
	  echo "</tr>";
	  $n= mssql_num_fields($programadosAnualizado) ; // numero de columnas
		mssql_data_seek($programadosAnualizado,0);
	
	  while ($fresult=mssql_fetch_array($programadosAnualizado))
	  {// recorrido de los resultados
		echo "<tr>";
		for ($i=1;$i<=$n-1;$i++)
		{
	
			echo "<td align='left'><font size=2 >".$fresult[$i]."</font></td>";
		}
		echo "</tr>";
		
		}
		
	echo "</table>";
	}
}
// ********** semestralizado********

if ($programadosSemestralizado!=false)
{
	if (mssql_num_rows($programadosSemestralizado)>0 )
	{
	  echo "<table width='95%' bgcolor='#FFFFFF' align='center'  border='1' bordercolor='#666666' cellpadding='2' cellspacing='0'>";
	  $arr=mssql_fetch_assoc($programadosSemestralizado);
	  foreach($arr as $indice=>$valor)
	  {
		$titulo='';
		if ($indice!='Codigocarrera')
		{
			if 	($indice=='curso') $indice='Curso';
			if 	($indice=='siglamateria') $indice='Sigla';
			if 	($indice=='nombremateria') $indice='Nombre Materia';
			if 	($indice=='numeroplanestudios') $indice='NPE';
		  echo "<td align='center' class='fila_titulo'><b>	  $indice</b></td>";
		}
	  }
	  echo "</tr>";
	  $n= mssql_num_fields($programadosSemestralizado) ; // numero de columnas
		mssql_data_seek($programadosSemestralizado,0);
	
	  while ($fresult=mssql_fetch_array($programadosSemestralizado))
	  {// recorrido de los resultados
		echo "<tr>";
		for ($i=1;$i<=$n-1;$i++)
		{
	
			echo "<td align='left'><font size=2 >".$fresult[$i]."</font></td>";
		}
		echo "</tr>";
		
		}
		
	echo "</table>";
	}
}

?>

<? include('pie.php');?>
</div>
</body>
</html>
