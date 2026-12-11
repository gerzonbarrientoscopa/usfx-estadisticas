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
    if (!isset($_POST["gestion"])) {$gestion = '';} else {$gestion=$_POST["gestion"];}
    if (!isset($_POST["tipoCurso"])) {$tipoCurso = '';} else {$tipoCurso=$_POST["tipoCurso"];}
    if (!isset($_POST["agrupadoPor"])) {$agrupadoPor = '';} else {$agrupadoPor=$_POST[agrupadoPor];}
    if (!isset($_POST["dpto"])) {$dpto = '';} else {$dpto=$_POST["dpto"];}

//    include("ConectarseEstadisticas.php");
//    $link=ConectarseEstadisticas();

    include("conexion.php");
    $link=conexion();


?>
<h2> <strong> POSTULANTES AL EXAMEN DE ADMISION</strong></h2>
<?php 
	echo "<form name='datos' method='post'>";
    $strSql = "select distinct Gestion, case when len(Gestion)>4 then SUBSTRING(Gestion,3,15) else Gestion end ordenar
              from CronogramaCursos
              order by 2 desc";
	$res=mssql_query($strSql,$link);
	echo "Gestion: <select name='gestion' onChange='this.form.submit()' >";
		echo "<option value='--'>elija...</option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value=$filas[Gestion]";
			if (trim($filas["Gestion"])==$gestion){ echo " selected ";}
			echo ">$filas[Gestion]</option>"; 
		}
		echo "</select>";

    $strSql = "select distinct  ma.CodigoModalidadAdmision, ma.NombreModalidadAdmision
              from CronogramaCursos cc
	              inner join ModalidadesAdmision ma on (cc.CodigoTipoCurso = ma.CodigoModalidadAdmision)
			  where Gestion='" . $gestion . "'
			  order by 2";
	$res=mssql_query($strSql,$link);
	echo "Tipo Curso: <select name='tipoCurso' onChange='this.form.submit()' >";
		echo "<option value='--'>elija... </option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value=$filas[CodigoModalidadAdmision]";
			if (trim($filas["CodigoModalidadAdmision"])==$tipoCurso){ echo " selected ";}
			echo ">$filas[NombreModalidadAdmision]</option>";
		}
		echo "</select>";		
		
		
	echo "<fieldset>";
		echo "<legend>Agrupado por:</legend>";
		echo "Carrera: <input type='radio' name='agrupadoPor' value='Ca' onclick='this.form.submit()'"; if ($agrupadoPor=='Ca') echo "checked"; echo "/>";
		echo "Departamento: <input type='radio' name='agrupadoPor' value='De' onclick='this.form.submit()'"; if ($agrupadoPor=='De') echo "checked"; echo "/>";
		echo "Provincia: <input type='radio' name='agrupadoPor' value='Pr' onclick='this.form.submit()'"; if ($agrupadoPor=='Pr') echo "checked"; echo "/>";
		echo "Area (Urbano,Rural): <input type='radio' name='agrupadoPor' value='Ur'  onclick='this.form.submit()'"; if ($agrupadoPor=='Ur') echo "checked"; echo "/>";        
	echo "</fieldset>";
	
	if ($agrupadoPor=='Pr'){
			$strSql="select CodigoDepartamento, NombreDepartamento from Departamentos where CodigoPais = 'BO' order by 2";
	$res=mssql_query($strSql,$link); 
	echo "Tipo Curso: <select name='dpto' onChange='this.form.submit()' >";
		echo "<option value='--'>elija... </option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value=$filas[CodigoDepartamento]";
			if (trim($filas["CodigoDepartamento"])==$dpto){ echo " selected ";}
			echo ">$filas[NombreDepartamento]</option>"; 
		}
		echo "</select>";
	}
	echo "</form>";
if (isset($agrupadoPor)){
	if ($agrupadoPor=='Ca'){$titulo="Por Carrera, detallando el Tipo de Colegio y Sexo"; $titCabecera="Carrera";}
	if ($agrupadoPor=='De'){$titulo="Por Facultad, detallando el Tipo de Colegio y Sexo"; $titCabecera="Facultad";}
	if ($agrupadoPor=='Pr'){$titulo="Por Provincias, detallando el Tipo de Colegio y Sexo"; $titCabecera="Provincia";}
	if ($agrupadoPor=='Ur'){$titulo="Por Colegios del Area Rural y Urmano, detallando el Tipo de Colegio y Sexo"; $titCabecera="Area";}
?>
<p>
<strong><?php echo $titulo; ?> <br>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b><?php echo $titCabecera; ?></b></td>
		<td align='center' class='fila_titulo' colspan="3"><b>Fiscal</b></td>
		<td align='center' class='fila_titulo' colspan="3"><b>Particular</b></td>
        <td align='center' class='fila_titulo' colspan="3"><b>Otro</b></td>
		<td align='center' class='fila_titulo' rowspan="2"><b>Total</b></td>
	</tr>
	<tr>
		<td align='center' class='fila_titulo'><b>Masculino</b></td>
		<td align='center' class='fila_titulo'><b>Femenino</b></td>
		<td align='center' class='fila_titulo'><b>Total</b></td>
		<td align='center' class='fila_titulo'><b>Masculino</b></td>
		<td align='center' class='fila_titulo'><b>Femenino</b></td>
		<td align='center' class='fila_titulo'><b>Total</b></td>
        <td align='center' class='fila_titulo'><b>Masculino</b></td>
        <td align='center' class='fila_titulo'><b>Femenino</b></td>
        <td align='center' class='fila_titulo'><b>Total</b></td>
	</tr>
<?php
    if ($agrupadoPor == 'Ca'){
 	    $strSql="select ca.nombreCortoCarrera,
                    count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'M' then mc.IdPersona end) FiscalMas,
                    count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'F' then mc.IdPersona end) FiscalFem,
                    count(case when c.CodigoTipoColegio = 'FI' then mc.IdPersona end) TotalFiscal,
                    count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'M' then mc.IdPersona end) ParitularMas,
                    count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'F' then mc.IdPersona end) ParitularFem,
                    count(case when c.CodigoTipoColegio = 'PA' then 'PA' end) TotalParitular,
                    count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'M' then mc.IdPersona end) OtroMas,
                    count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'F'  then mc.IdPersona end) OtroFem,
                    count(case when c.CodigoTipoColegio is NULL then mc.IdPersona end) TotalOtro,
                    count(*) Total
                from MatriculasCursos mc
                    inner join Carreras ca on (mc.CodigoCarrera = ca.CodigoCarrera)
                    inner join Personas pe on (mc.IdPersona = pe.IdPersona)
                        left join PersonasColegios pc on (mc.IdPersona = pc.IdPersona)
                        left join Colegios c on (pc.CodigoRUEColegio = c.CodigoRUEColegio)
                  where mc.Gestion = '$gestion' and mc.CodigoTipoCurso = '$tipoCurso' and mc.CodigoEstadoMatricula in ('V','P') 
                  group by ca.nombreCortoCarrera
                  order by Total desc";
    }
    if ($agrupadoPor == 'De'){
        $strSql = "select de.NombreDepartamento,
                        count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'M' then mc.IdPersona end) FiscalMas,
                        count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'F' then mc.IdPersona end) FiscalFem,
                        count(case when c.CodigoTipoColegio = 'FI' then mc.IdPersona end) TotalFiscal,
                        count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'M' then mc.IdPersona end) ParitularMas,
                        count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'F' then mc.IdPersona end) ParitularFem,
                        count(case when c.CodigoTipoColegio = 'PA' then 'PA' end) TotalParitular,
                        count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'M' then mc.IdPersona end) OtroMas,
                        count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'F'  then mc.IdPersona end) OtroFem,
                        count(case when c.CodigoTipoColegio is NULL then mc.IdPersona end) TotalOtro,
                        count(*) Total
                    from MatriculasCursos mc
                        inner join Personas pe on (mc.IdPersona = pe.IdPersona)
						inner join Lugares l on (pe.IdLugarNacimiento = l.IdLugar)
                        inner join Departamentos de on (l.CodigoPais = de.CodigoPais and l.CodigoDepartamento = de.CodigoDepartamento)
                        left join PersonasColegios pc on (mc.IdPersona = pc.IdPersona)
                        left join Colegios c on (pc.CodigoRUEColegio = c.CodigoRUEColegio)
                    where mc.Gestion = '$gestion' and mc.CodigoTipoCurso = '$tipoCurso' and l.CodigoPais = 'BO' and mc.CodigoEstadoMatricula in ('V','P') 
                    group by de.NombreDepartamento
                    order by Total desc";
    }
    if ($agrupadoPor=='Pr'){
        $strSql = "select pr.NombreProvincia,
                        count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'M' then mc.IdPersona end) FiscalMas,
                        count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'F' then mc.IdPersona end) FiscalFem,
                        count(case when c.CodigoTipoColegio = 'FI' then mc.IdPersona end) TotalFiscal,
                        count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'M' then mc.IdPersona end) ParitularMas,
                        count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'F' then mc.IdPersona end) ParitularFem,
                        count(case when c.CodigoTipoColegio = 'PA' then 'PA' end) TotalParitular,
                        count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'M' then mc.IdPersona end) OtroMas,
                        count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'F'  then mc.IdPersona end) OtroFem,
                        count(case when c.CodigoTipoColegio is NULL then mc.IdPersona end) TotalOtro,
                        count(*) Total
                    from MatriculasCursos mc
                        inner join Personas pe on (mc.IdPersona = pe.IdPersona)
						inner join Lugares l on (pe.IdLugarNacimiento = l.IdLugar)
                        inner join Provincias pr on (l.CodigoPais = pr.CodigoPais and l.CodigoDepartamento = pr.CodigoDepartamento and l.CodigoProvincia = pr.CodigoProvincia)
                        left join PersonasColegios pc on (mc.IdPersona = pc.IdPersona)
                        left join Colegios c on (pc.CodigoRUEColegio = c.CodigoRUEColegio)
                    where mc.Gestion = '$gestion' and mc.CodigoTipoCurso = '$tipoCurso' and l.CodigoPais = 'BO' and l.CodigoDepartamento = '$dpto' and mc.CodigoEstadoMatricula in ('V','P')
                    group by pr.NombreProvincia
                    order by Total desc";
    }
    if ($agrupadoPor=='Ur'){
        $strSql="select case when lu.Urbano = 1 then 'Urbano' else 'Rural' end,
                    count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'M' then mc.IdPersona end) FiscalMas,
                    count(case when c.CodigoTipoColegio = 'FI' and pe.Sexo = 'F' then mc.IdPersona end) FiscalFem,
                    count(case when c.CodigoTipoColegio = 'FI' then mc.IdPersona end) TotalFiscal,
                    count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'M' then mc.IdPersona end) ParitularMas,
                    count(case when c.CodigoTipoColegio = 'PA' and pe.Sexo = 'F' then mc.IdPersona end) ParitularFem,
                    count(case when c.CodigoTipoColegio = 'PA' then 'PA' end) TotalParitular,
                    count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'M' then mc.IdPersona end) OtroMas,
                    count(case when c.CodigoTipoColegio is NULL and pe.Sexo = 'F'  then mc.IdPersona end) OtroFem,
                    count(case when c.CodigoTipoColegio is NULL then mc.IdPersona end) TotalOtro,
                    count(*) Total
                from MatriculasCursos mc
                    inner join Personas pe on (mc.IdPersona = pe.IdPersona)
                    inner join Lugares lu on (pe.IdLugarNacimiento = lu.IdLugar)
                    left join PersonasColegios pc on (mc.IdPersona = pc.IdPersona)
                    left join Colegios c on (pc.CodigoRUEColegio = c.CodigoRUEColegio)
                where mc.Gestion = '$gestion' and mc.CodigoTipoCurso = '$tipoCurso' and lu.CodigoPais = 'BO'  and mc.CodigoEstadoMatricula in ('V','P')
                group by lu.Urbano
                order by Total desc";
    }
    $result=mssql_query($strSql,$link);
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
  while ($fresult=mssql_fetch_array($result))
  {// recorrido de los resultados
    echo "<tr>";
		echo "<td align='left'><font size=2 >".$fresult[0]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[1]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[2]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[3]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[4]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[5]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[6]."</font></td>";
		echo "<td align='right'><font size=2 >".$fresult[7]."</font></td>";
        echo "<td align='right'><font size=2 >".$fresult[8]."</font></td>";
        echo "<td align='right'><font size=2 >".$fresult[9]."</font></td>";
        echo "<td align='right'><font size=2 >".$fresult[10]."</font></td>";
		$total1+=$fresult[1];
		$total2+=$fresult[2];
		$total3+=$fresult[3];
		$total4+=$fresult[4];
		$total5+=$fresult[5];
		$total6+=$fresult[6];
		$total7+=$fresult[7];
        $total8+=$fresult[8];
        $total9+=$fresult[9];
        $total10+=$fresult[10];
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
	echo "</tr>";
   
}
?>

</table><br><br><br>
<?php include('pie.php');?>
</div>
</body>
</html>
