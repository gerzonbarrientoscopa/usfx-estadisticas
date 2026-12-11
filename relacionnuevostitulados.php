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
extract($_POST);
include("conexion.php");
$link=conexion();
if (isset($carrera)) {
    $datos=explode('-',$carrera);
    $carrera = $datos[0];
    $sede =$datos[1];
}
else
{
    $carrera=0;
    $sede='0';
}
//if (!isset($gestion)) {$gestion = '2012';};
if (!isset($porCarrera)) {$porCarrera = 0;};

$gestion = '2021';
?>
<h2> <strong> RELACION DE NUEVOS Y TITULADOS -- Formulario A-4 </strong></h2>
<?php 
	echo "<form name='datos' method='post'>";
		    echo "Datos por: General: <input type='radio' name='porCarrera' value='0'";
			    if ($porCarrera=='0') {echo "checked ";};
                    echo " onclick ='this.form.submit()'/>";
			echo "Por Carrera: <input type='radio' name='porCarrera' value='1' ";
		 		if ($porCarrera=='1') echo "checked ";
                    echo "onclick ='this.form.submit()'/>";
    if ($porCarrera == '1') {
            $strSql="SELECT c.CodigoCarrera,NombreCortoCarrera = NombreCortoCarrera +'('+ NombreSede+')', s.CodigoSede
            FROM  Carreras c,carrerasSedes cs,  sedes s
            WHERE c.codigocarrera=cs.codigocarrera
                AND cs.codigoSede=s.codigoSede
            ORDER BY  NombreCortoCarrera";
            $res=mssql_query($strSql,$link); 

            echo "Carrera: <select name='carrera' onChange='this.form.submit()' >";
            echo "<option value='--'>elija... </option>";
            while ($filas=mssql_fetch_array($res)){
                echo "<option value='".$filas['CodigoCarrera']."-".$filas['CodigoSede']."'";
                
                if (trim($filas["CodigoCarrera"]).'-'.trim($filas["CodigoSede"])==$carrera.'-'.$sede){ echo " selected ";}
                echo ">$filas[NombreCortoCarrera]</option>";
            }
            echo "</select>";
    }
    else{
        $carrera = 0;
        $sede = '0';
    }
//
//	$strSql="select distinct case when len(GestionAcademica)>4 then SUBSTRING(GestionAcademica,3,15) else GestionAcademica end GestionAcademica
//			from Programaciones
//			where CodigoCarrera = $carrera
//			order by 1 desc";
//	$res=mssql_query($strSql,$link);
//	echo "Gestion: <select name='gestion' onChange='this.form.submit()' >";
//	echo "<option value='--'>elija...</option>";
//	while ($filas=mssql_fetch_array($res)){
//		echo "<option value=$filas[GestionAcademica]";
//		if (trim($filas["GestionAcademica"])==$gestion){ echo " selected ";}
//		echo ">$filas[GestionAcademica]</option>";
//	}
//	echo "</select>";

	echo "</form>";
?>
<p>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b>Carrera</b></td>
        <td align='center' class='fila_titulo' rowspan="2"><b>Tipo</b></td>
        <td align='center' class='fila_titulo' colspan="5"><b>Gestion</b></td>
	</tr>
	<tr>
    
		
		
        <td align='center' class='fila_titulo'><b>2021</b></td>
        <td align='center' class='fila_titulo'><b>2022</b></td>
		<td align='center' class='fila_titulo'><b>2023</b></td>
		<td align='center' class='fila_titulo'><b>2024</b></td>
		<td align='center' class='fila_titulo'><b>2025</b></td>
        
	</tr>
<?php
 	$strSql="exec EST_NuevosTitulados '" . $gestion . "'," . $carrera.",'".$sede."'";
    
	$result=mssql_query($strSql,$link);
	while ($fresult=mssql_fetch_array($result)) {// recorrido de los resultados
		echo "<tr>";
		echo "<td align='left'><font size=2 >" . $fresult[0] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[1] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[2] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[3] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[4] . "</font></td>";
		echo "<td align='right'><font size=2 >" . $fresult[5] . "</font></td>";
        echo "<td align='right'><font size=2 >" . $fresult[6] . "</font></td>";
		echo "</tr>";
	}
?>

</table>
<?php include('pie.php');?>
</div>
</body>
</html>
