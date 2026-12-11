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
//include("ConectarseEstadisticas.php");
//$link=ConectarseEstadisticas();
include("conexion.php");
$link=conexion();

if (!isset($carrera)) {$carrera = 0;};
if (!isset($gestion)) {$gestion = '';};
if (!isset($tipoCurso)) {$tipoCurso = '';};
if (!isset($agrupadoPor)) {$agrupadoPor = '';};
if (!isset($dpto)) {$dpto = '';};
if (!isset($titCabecera)) {$titCabecera = '';};
if (!isset($titulo)) {$titulo = '';};

?>
<h2> <strong> NUEVOS </strong></h2>
<?php 
	echo "<form name='datos' method='post'>";
	$strSql="select * from Carreras order by NombreCortoCarrera";
	$res=mssql_query($strSql,$link); 
	echo "Carrera: <select name='carrera' onChange='this.form.submit()' >";
		echo "<option value='--'>elija... </option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value=$filas[CodigoCarrera]";
			if (trim($filas["CodigoCarrera"])==$carrera){ echo " selected ";}
			echo ">$filas[NombreCortoCarrera]</option>";
		}
		echo "</select>";

	$strSql="select distinct GestionAcademica, case when len(GestionAcademica)>4 then SUBSTRING(GestionAcademica,3,15) else GestionAcademica end ordenar
			from Matriculas
			where CodigoCarrera = $carrera and CodigoModalidadCurso in ('NA','NS')
			order by 2 desc";
	$res=mssql_query($strSql,$link);
	echo "Gestion: <select name='gestion' onChange='this.form.submit()' >";
	echo "<option value='--'>elija...</option>";
	while ($filas=mssql_fetch_array($res)){
		echo "<option value=$filas[GestionAcademica]";
		if (trim($filas["GestionAcademica"])==$gestion){ echo " selected ";}
		echo ">$filas[GestionAcademica]</option>";
	}
	echo "</select>";
//	echo "<fieldset>";
//		echo "<legend>Agrupado por:</legend>";
//		echo "Carrera: <input type='radio' name='agrupadoPor' value='Ca' onclick='this.form.submit()'"; if ($agrupadoPor=='Ca') echo "checked"; echo "/>";
//		echo "Departamento: <input type='radio' name='agrupadoPor' value='De' onclick='this.form.submit()'"; if ($agrupadoPor=='De') echo "checked"; echo "/>";
//		echo "Provincia: <input type='radio' name='agrupadoPor' value='Pr' onclick='this.form.submit()'"; if ($agrupadoPor=='Pr') echo "checked"; echo "/>";
//		echo "Area (Urbano,Rural): <input type='radio' name='agrupadoPor' value='Ur'  onclick='this.form.submit()'"; if ($agrupadoPor=='Ur') echo "checked"; echo "/>";
//	echo "</fieldset>";
	
	if ($agrupadoPor=='Pr'){
			$strSql="select distinct CodigoDpto, NombreDepartamento 
			from MatriculasEAPorProcedenciaDelColegio
			where Gestion='".$gestion."' and CodigoPais='BO'";
	$res=mssql_query($strSql,$link); 
	echo "Tipo Curso: <select name='dpto' onChange='this.form.submit()' >";
		echo "<option value='--'>elija... </option>";
		while ($filas=mssql_fetch_array($res)){
			echo "<option value=$filas[CodigoDpto]";
			if (trim($filas["CodigoDpto"])==$dpto){ echo " selected ";}
			echo ">$filas[NombreDepartamento]</option>"; 
		}
		echo "</select>";
	}
	echo "</form>";
if (isset($agrupadoPor)){
//	if ($agrupadoPor=='Mo'){$titulo="Por Modalidad de Ingreso, detallando el Tipo de Colegio y Sexo"; $titCabecera="Modalidad de Ingreso";}
//	if ($agrupadoPor=='De'){$titulo="Por Facultad, detallando el Tipo de Colegio y Sexo"; $titCabecera="Facultad";}
//	if ($agrupadoPor=='Pr'){$titulo="Por Provincias, detallando el Tipo de Colegio y Sexo"; $titCabecera="Provincia";}
//	if ($agrupadoPor=='Ur'){$titulo="Por Colegios del Area Rural y Urmano, detallando el Tipo de Colegio y Sexo"; $titCabecera="Area";}
?>
<p>
<strong><?php echo $titulo; ?> <br>
<table border="1" width="95%" bgcolor="#FFFFFF"  bordercolor="#666666" align="center" cellpadding="2" cellspacing="0" > 
	<tr>
		<td align='center' class='fila_titulo' rowspan="2"><b>Modalidad Ingreso</b></td>
		<td align='center' class='fila_titulo' colspan="3"><b>Fiscal</b></td>
		<td align='center' class='fila_titulo' colspan="3"><b>Particular</b></td>
		<td align='center' class='fila_titulo' colspan="3"><b>Otros</b></td>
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
//if ($agrupadoPor=='Ca'){
 	$strSql="select ma.NombreModalidadAdmision, 
				count(case when c.CodigoTipoColegio = 'FI' and p.Sexo = 'M' then ma.NombreModalidadAdmision end) FIMas,
				count(case when c.CodigoTipoColegio = 'FI' and p.Sexo = 'F' then ma.NombreModalidadAdmision end) FIFem,
				count(case when c.CodigoTipoColegio = 'FI' then ma.NombreModalidadAdmision end) FITotal,
				count(case when c.CodigoTipoColegio = 'PA' and p.Sexo = 'M' then ma.NombreModalidadAdmision end) PAMas,
				count(case when c.CodigoTipoColegio = 'PA' and p.Sexo = 'F' then ma.NombreModalidadAdmision end) PAFem,
				count(case when c.CodigoTipoColegio = 'PA' then ma.NombreModalidadAdmision end) PATotal,
				count(case when c.CodigoTipoColegio is null and p.Sexo = 'M' then ma.NombreModalidadAdmision end) OtrosMas,
				count(case when c.CodigoTipoColegio is null and p.Sexo = 'F' then ma.NombreModalidadAdmision end) OtrosFem,
				count(case when c.CodigoTipoColegio is null then ma.NombreModalidadAdmision end) OtrosTotal,
				count(*) Total
			from Universitarios u
				inner join Matriculas m on (u.CU = m.CU and u.GestionIngreso = m.GestionAcademica)
				inner join ModalidadesAdmision ma on (u.CodigoModalidadAdmision = ma.CodigoModalidadAdmision)
				inner join Personas p on (u.IdPersona = p.IdPersona)
				left join PersonasColegios pc on (p.IdPersona = pc.IdPersona)
				left join Colegios c on (pc.CodigoRUEColegio = c.CodigoRUEColegio) 
			where u.CodigoCarrera = " . $carrera ." and GestionIngreso = '" . $gestion . "' and m.CodigoModalidadCurso in ('NA','NS')
			group by ma.NombreModalidadAdmision";
//}
//if ($agrupadoPor=='De'){
// 	$strSql="select NombreDepartamento,
//				count(case when CodigoTipoColegio='FI' and Sexo='F' then CodigoColegio end) FiscalFem,
//				count(case when CodigoTipoColegio='FI' and Sexo='M' then CodigoColegio end) FiscalMas,
//				count(case when CodigoTipoColegio='FI' then CodigoColegio end) TotalFiscalFemMas,
//				count(case when CodigoTipoColegio='PA' and Sexo='F' then CodigoColegio end) ParitularFem,
//				count(case when CodigoTipoColegio='PA' and Sexo='M' then CodigoColegio end) ParitularMas,
//				count(case when CodigoTipoColegio='PA' then CodigoColegio end) TotalParticularFemMas,
//				count(*) Total
//		from MatriculasEAPorProcedenciaDelColegio
//		where Gestion='$gestion' and CodigoTipoCurso='$tipoCurso' and CodigoPais='BO'
//		group by NombreDepartamento
//		order by 1";
//}
//if ($agrupadoPor=='Pr'){
// 	$strSql="select NombreProvincia,
//				count(case when CodigoTipoColegio='FI' and Sexo='F' then CodigoColegio end) FiscalFem,
//				count(case when CodigoTipoColegio='FI' and Sexo='M' then CodigoColegio end) FiscalMas,
//				count(case when CodigoTipoColegio='FI' then CodigoColegio end) TotalFiscalFemMas,
//				count(case when CodigoTipoColegio='PA' and Sexo='F' then CodigoColegio end) ParitularFem,
//				count(case when CodigoTipoColegio='PA' and Sexo='M' then CodigoColegio end) ParitularMas,
//				count(case when CodigoTipoColegio='PA' then CodigoColegio end) TotalParticularFemMas,
//				count(*) Total
//		from MatriculasEAPorProcedenciaDelColegio
//		where Gestion='$gestion' and CodigoTipoCurso='$tipoCurso' and CodigoPais='BO' and CodigoDpto='$dpto'
//		group by NombreProvincia
//		order by 1";
//}
//if ($agrupadoPor=='Ur'){
// 	$strSql="select UrbanoRural,
//				count(case when CodigoTipoColegio='FI' and Sexo='F' then CodigoColegio end) FiscalFem,
//				count(case when CodigoTipoColegio='FI' and Sexo='M' then CodigoColegio end) FiscalMas,
//				count(case when CodigoTipoColegio='FI' then CodigoColegio end) TotalFiscalFemMas,
//				count(case when CodigoTipoColegio='PA' and Sexo='F' then CodigoColegio end) ParitularFem,
//				count(case when CodigoTipoColegio='PA' and Sexo='M' then CodigoColegio end) ParitularMas,
//				count(case when CodigoTipoColegio='PA' then CodigoColegio end) TotalParticularFemMas,
//				count(*) Total
//		from MatriculasEAPorProcedenciaDelColegio
//		where Gestion='$gestion' and CodigoTipoCurso='$tipoCurso' and CodigoPais='BO'
//		group by UrbanoRural
//		order by 1";
//}
	//echo $strSql;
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
	while ($fresult=mssql_fetch_array($result)) {// recorrido de los resultados
		//echo "<tr>";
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

</table>Nota: Nuevo se considera aquel Universitario que obtuvo su CU y haberse Matriculado al curso regular <br><br><br>
<?php include('pie.php');?>
</div>
</body>
</html>
