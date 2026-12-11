<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<link rel="stylesheet" href="style.css" type="text/css">
<!--[if IE]>
  <link rel="stylesheet" type="text/css" href="ie.css" />
<![endif]-->
<script language="javascript">
window.status='Universidad San Francisco Xavier en cifras';
</script>
<META NAME="USFX" CONTENT="en cifras">
<META NAME="Keywords" CONTENT="Universidad en cifras">
<META NAME="USFX en cifras" CONTENT="">
</HEAD>

<body><div id="maincol">
<?
include("ConectarseEstadisticas.php");
$link=ConectarseEstadisticas();
$result=mssql_query('select distinct FechaActualizacion from RegularesGestion',$link);
$Dato= mssql_fetch_array($result);
?>
<h2> <strong>
EVOLUCION DE LA MATRICULA REGULAR GESTIONES 1995-<? list( $month, $day, $year ) = split( '[-: /]', $Dato["FechaActualizacion"]);
echo $year ?></strong></h2>
<strong>Por Facultad distinguiendo Sexo
<br>
Fecha - hora  de actualizaci&oacute;n:</strong>  </b><? echo $Dato["FechaActualizacion"] ?></p>
<table border="1"  width="95%" bgcolor="#FFFFFF" bordercolor="#666666"  align="center" cellpadding="2" cellspacing="0" >
  <TR> 
<?
  $Cadena="exec MatriculaFacultadRegulares";
  $result=mssql_query($Cadena,$link); 
  $arr=mssql_fetch_assoc($result);
  $i=0;
  $j=4;
  foreach($arr as $indice=>$valor) //graficando la cabecera de la tabla
  {
    if ($i==0)
	{
      echo "<td rowspan='2' class='fila_titulo' align='center'><font color= 'white'><b>$indice</b></font></td>";
	}
    if ($i==$j)
	{
      echo "<td colspan='3' class='fila_titulo' align='center'><font color= 'white'><b>$indice</b></font></td>";
	  $j+=3;
	}
	$i++;
  }
  echo "</tr>";
  echo "<tr>";
  $i=0;
  foreach($arr as $indice=>$valor) //graficando los subtitulos, jem Mas. Fem
  {
    if ($i>1 )
	{
	  if (substr($indice,4)=='Mas'||substr($indice,4)=='Fem')
	  {
        echo "<td align='center' class='fila_titulo'><font color= 'white'><b>".substr($indice,4)."</b></font></td>";
	  }
	  else
	  {
	    echo "<td align='center' class='fila_titulo'><font color= 'white'><b>Total</b></font></td>";
	  }
	}
 	$i++;
  }
  echo "</tr>";
  $n= mssql_num_fields($result) ; // numero de columnas
  mssql_data_seek($result,0);
  while ($fresult=mssql_fetch_array($result))
  {// recorrido de los resultados
    echo "<tr>";
    for ($i=0;$i<=$n-1;$i++)
	{
	   if ($i!=1 )
	   {
          echo "<td align='left'><font size=2 >&nbsp;".$fresult[$i]."</font></td>";
		  $Total[$i]=$Total[$i]+$fresult[$i];
	   }
    }
    echo "</tr>";
  }
  echo "<tr>";
  for ($i=0;$i<=$n-1;$i++)
  {
	if ($i==0)
	{
       echo "<td align='center'><b>Total</b></td>";
	}
    if ($i>1)
	{
       echo "<td align='center'><b>".$Total[$i]."</b></td>";
	}
  }
  echo "</tr>";
?>
</table>
<br><br>
<? include('pie.php');?>
</div>
</body>
</html>