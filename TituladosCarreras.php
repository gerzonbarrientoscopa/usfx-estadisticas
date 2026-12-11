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
</HEAD>
<body>
<div id="maincol">
<?
include("ConectarseEstadisticas.php");
$link=ConectarseEstadisticas();
$result=mssql_query('select distinct FechaActualizacion from Titulos',$link);
$Dato= mssql_fetch_array($result);
?>
<h2> <strong>  EVOLUCION DE TITULOS OTORGADOS</strong></h2>
<td><p align=left><b>Fecha y hora de Actualizacion:</b> <? echo  $Dato["FechaActualizacion"] ?></p></td>
<table border="1"  width="95%" bgcolor="#FFFFFF" align="center"  bordercolor="#666666"  cellpadding="2" cellspacing="0"> <tr>
<?
  $Cadena="exec TituladosCarrera";
  $result=mssql_query($Cadena,$link); 
  $arr=mssql_fetch_assoc($result);
  $i=0;
  $j=4;
  foreach($arr as $indice=>$valor)
  {
    if ($i==0)
	{
      echo "<td align='center' class='fila_titulo' bgcolor='#638cb5'><font color= 'white'><b>$indice</b></font></td>";
	}
    if ($i==$j)
	{
      echo "<td align='center' class='fila_titulo' bgcolor='#638cb5'><font color= 'white'><b>$indice</b></font></td>";
	  $j+=3;
	}
	$i++;
  }
  echo "</tr>";
  $n= mssql_num_fields($result) ; // numero de columnas
  mssql_data_seek($result,0);
  while ($fresult=mssql_fetch_array($result))
  {// recorrido de los resultados
    echo "<tr>";
	$j=4;
    for ($i=0;$i<=$n-1;$i++)
	{
	  if ($i==0)
	  {
        echo "<td align='left'><font size=2 >".$fresult[$i]."</font></td>";
	  }
 	  if ($i==$j)
	  {
        echo "<td align=right><font size=2 >&nbsp;".$fresult[$i]."</font></td>";
		$j+=3;
		$Total[$i]=$Total[$i]+$fresult[$i];
	  }
    }
    echo "</tr>";

  }
  echo "<tr>";
  $j=4;
  for ($i=0;$i<=$n-1;$i++)
  {
	if ($i==0)
	{
       echo "<td align='center'><b>Total</b></td>";
	}
    if ($i==$j)
	{
       echo "<td align='center'><b>".$Total[$i]."</b></td>";
	   $j+=3;
	}
  }
  echo "</tr>";
?>

</table><br><br><br>
<? include('pie.php');?>
</div>
</body>
</html>