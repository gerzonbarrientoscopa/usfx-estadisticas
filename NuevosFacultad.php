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
//include("ConectarseEstadisticas.php");
//$link=ConectarseEstadisticas();
include("conexion.php");
$link=conexion();
$gestion = '2021';
?>
<h2> <strong> EVOLUCION DE LA MATRICULA NUEVOS, 5 GESTIONES ULTIMAS</h2>
<p><strong>Por Facultad - Anualizadas y 1er. Semestre</strong></p>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
<?php
  $Cadena="exec EST_NuevosFacultad '" . $gestion . "', 1";
  $result=mssql_query($Cadena,$link); 
  $arr=mssql_fetch_assoc($result);
  $i=0;
  //$j=4;
  foreach($arr as $indice=>$valor)
  {
    //if ($i==0)
	//{
      echo "<td align='center' class='fila_titulo'><b>$indice</b></td>";
	//}
    //if ($i==$j)
	//{
      //echo "<td align='center' class='fila_titulo'><b>$indice</b></td>";
	  //$j+=3;
	//}
	$i++;
  }
  echo "</tr>";
  $n= mssql_num_fields($result) ; // numero de columnas
  mssql_data_seek($result,0);
  while ($fresult=mssql_fetch_array($result))
  {// recorrido de los resultados
    echo "<tr>";
	//$j=4;
    for ($i=0;$i<=$n-1;$i++)
	{
	  //if ($i==0)
	  //{
        echo "<td align='left'><font size=2 >".$fresult[$i]."</font></td>";
	  //}
 	  //if ($i==$j)
        if ($i > 0){
            $Total[$i]=$Total[$i]+$fresult[$i];
        }
	  //{
        //echo "<td align=right><font size=2 >".$fresult[$i]."</font></td>";
		//$j+=3;
		//$Total[$i]=$Total[$i]+$fresult[$i];
	  //}
    }
    echo "</tr>";

  }
  echo "<tr>";
  $j=4;
  for ($i=0;$i<=$n-1;$i++)
  {
	if ($i==0){
       echo "<td align='center'><b>Total</b></td>";
	}
    //if ($i==$j)
    else {
       echo "<td align='center'><b>".$Total[$i]."</b></td>";
	   //$j+=3;
	}
  }
  echo "</tr>";
?>
</table><br>
    <p><strong>Por Facultad - 2do. Semestre</strong></p>
    <table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" >
        <?php
        $Cadena="exec EST_NuevosFacultad '" . $gestion . "', 0";
        $result=mssql_query($Cadena,$link);
        $arr=mssql_fetch_assoc($result);
        $i=0;
        $j=4;
        foreach($arr as $indice=>$valor)
        {
            //if ($i==0)
            //{
                echo "<td align='center' class='fila_titulo'><b>$indice</b></td>";
            //}
            //if ($i==$j)
            //{
                //echo "<td align='center' class='fila_titulo'><b>$indice</b></td>";
                //$j+=3;
            //}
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
                //if ($i==0)
                //{
                    echo "<td align='left'><font size=2 >".$fresult[$i]."</font></td>";
                //}
//                if ($i==$j)
//                {
//                    echo "<td align=right><font size=2 >".$fresult[$i]."</font></td>";
//                    $j+=3;
//                    $TotalSem[$i]=$TotalSem[$i]+$fresult[$i];
//                }
                if ($i>0){
                    $TotalSem[$i]=$TotalSem[$i]+$fresult[$i];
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
//            if ($i==$j)
            else
            {
                echo "<td align='center'><b>".$TotalSem[$i]."</b></td>";
                //$j+=3;
            }
        }
        echo "</tr>";
        ?>
    </table
<?php include('pie.php');?>
</div>
</body>
</html>