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

    include("conexion.php");
    $link=conexion();

    $Cadena="Select  nombrecarrera as  [Nombre Carrera] , isnull([2021],'0-0') as [2021],
    isnull([2022],'0-0') as [2022],
    isnull([2023],'0-0') as [2023],
    isnull([2024],'0-0') as [2024],
    isnull([2025],'0-0') as [2025],
    isnull([2026],'0-0') as [2026] from 
    (Select isnull(a.codigocarrera,b.codigocarrera) as codigocarrera, isnull(a.nombrecarrera, b.nombrecarrera) as nombrecarrera, 
isnull(a.gestion, b.gestion) as gestion, rtrim(cast(isnull(egresados,0) as char))+'-'+ rtrim(cast(isnull(titulados,0) as char)) as final
    from 
    (Select c.codigocarrera, nombrecarrera = nombrecarrera+ '('+nombresede+')', s.codigosede, 
    case when len(gestionAcademica)=4 then gestionacademica else substring(gestionacademica, 3,4) end gestion, count(*) egresados
    from egresados e, carreras c, universitarios u, sedes s
    where e.codigocarrera=c.codigocarrera
	and e.cu=u.cu
	and s.CodigoSede=u.CodigoSede
    and case when len(gestionAcademica)=4 then gestionacademica else substring(gestionacademica, 3,4) end in ('2026','2025','2024','2023','2022','2021')
    group by c.codigocarrera,nombrecarrera+ '('+nombresede+')', s.codigosede, case when len(gestionAcademica)=4 then gestionacademica else substring(gestionacademica, 3,4) end
    ) as a full join 

    (Select c.codigocarrera,nombrecarrera =  nombrecarrera+'('+nombresede+')', u.codigosede, year(Fechaemision) gestion, count(*) titulados
    from personastitulos e, carreras c, titulos t, universitarios u, sedes s , Pr_Resolucion re
        
    where substring(cupersonatitulo, 1, charindex('-',cupersonatitulo)-1) =c.codigocarrera
    and year(Fechaemision) in  ('2026','2025','2024','2023','2022','2021') and cupersonatitulo like '%-%'
    and e.IdTitulo= t.IdTitulo
    and t.tipotitulo ='DiplomaAcademico'
	and u.cu=e.cupersonatitulo
	and s.codigosede = u.codigosede
     and re.CodigoCarrera = c.CodigoCarrera
       AND re.IdPersona = e.IdPersona
       AND re.IdTitulo = e.IdTitulo
    group by c.codigocarrera,nombrecarrera+'('+nombresede+')', u.codigosede, year(Fechaemision)) as b
    on ( a.codigocarrera=b.codigocarrera
    and a.gestion  = b.gestion
	and a.codigosede  = b.codigosede)

	) as b

    pivot (max(final) for gestion in ([2021],[2022],[2023],[2024],[2025],[2026])) as p";

    
    $result=mssql_query($Cadena,$link); 
    $arr=mssql_fetch_assoc($result);

?>
<h2> <strong> EGRESADOS - TITULADOS</strong></h2>
<p>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
<?php
$i=0;
    echo "<tr>";
 foreach($arr as $indice=>$valor)
  {
    if ($i>0)
        $col="colspan=2";
    else
        $col="rowspan=2";
      echo "<td $col align='center' class='fila_titulo' ><b>$indice</b></td>";
	
	$i++;
  }
    echo "</tr>";
  $i=0;
  echo "<tr>";
 foreach($arr as $indice=>$valor)
  {
    if ($i>0){
       echo "<td align='center' class='fila_titulo' ><b>Egresados</b></td>";
        echo "<td align='center' class='fila_titulo' ><b>Titulados</b></td>";
    }
	
	$i++;
  }




  echo "</tr>";




     $total1=0;
    $total2=0;
    $total3=0;
    $total4=0;
    $total5=0;
    $total6=0;
    $total7=0;
    $total8=0;
    $total9=0;
    $total10=0;
    $total11=0;
    $total12=0;
      mssql_data_seek($result,0);
  while ($fresult=mssql_fetch_array($result))
  {// recorrido de los resultados
    echo "<tr>";
        
		echo "<td align='left'><font size=2 >".$fresult[0]."</font></td>";
        $row1=explode('-',$fresult[1]);
		echo "<td align='right'><font size=2 >".$row1[0]."</font></td>";
        echo "<td align='right'><font size=2 >".$row1[1]."</font></td>";
        $row2=explode('-',$fresult[2]);
		echo "<td align='right'><font size=2 >".$row2[0]."</font></td>";
        echo "<td align='right'><font size=2 >".$row2[1]."</font></td>";

        $row3=explode('-',$fresult[3]);
		echo "<td align='right'><font size=2 >".$row3[0]."</font></td>";
        echo "<td align='right'><font size=2 >".$row3[1]."</font></td>";


        $row4=explode('-',$fresult[4]);
		echo "<td align='right'><font size=2 >".$row4[0]."</font></td>";
        echo "<td align='right'><font size=2 >".$row4[1]."</font></td>";

        $row5=explode('-',$fresult[5]);
		echo "<td align='right'><font size=2 >".$row5[0]."</font></td>";
        echo "<td align='right'><font size=2 >".$row5[1]."</font></td>";

        $row6=explode('-',$fresult[6]);
		echo "<td align='right'><font size=2 >".$row6[0]."</font></td>";
        echo "<td align='right'><font size=2 >".$row6[1]."</font></td>";

		$total1+=$row1[0];
		$total2+=$row1[1];
		$total3+=$row2[0];
		$total4+=$row2[1];
		$total5+=$row3[0];
		$total6+=$row3[1];
		$total7+=$row4[0];
        $total8+=$row4[1];
        $total9+=$row5[0];
        $total10+=$row5[1];
        $total11+=$row6[0];
        $total12+=$row6[1];
	echo "</tr>";
   }
   	echo "<tr>";
	echo "<td align='left' class='fila_titulo'><font size=2 >TOTALES</font></td>";
	echo "<td align='right' class='fila_titulo'><font size=2 >".$total1."</font></td>";
	echo "<td align='right' class='fila_titulo'><font size=2 >".$total2."</font></td>";
	echo "<td align='right' class='fila_titulo'><font size=2 >".$total3."</font></td>";
	echo "<td align='right' class='fila_titulo'><font size=2 >".$total4."</font></td>";
	echo "<td align='right' class='fila_titulo'><font size=2 >".$total5."</font></td>";
	echo "<td align='right' class='fila_titulo'><font size=2 >".$total6."</font></td>";
    echo "<td align='right' class='fila_titulo'><font size=2 >".$total7."</font></td>";
    echo "<td align='right' class='fila_titulo'><font size=2 >".$total8."</font></td>";
    echo "<td align='right' class='fila_titulo'><font size=2 >".$total9."</font></td>";
    echo "<td align='right' class='fila_titulo'><font size=2 >".$total10."</font></td>";
    echo "<td align='right' class='fila_titulo'><font size=2 >".$total11."</font></td>";
    echo "<td align='right' class='fila_titulo'><font size=2 >".$total12."</font></td>";

	Echo "</tr>";
   

?>

</table><br><br><br>
<?php include('pie.php');?>
</div>
</body>
</html>
