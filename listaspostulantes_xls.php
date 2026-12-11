<?php
header("Content-type: application/vnd.ms-excel"); 
header("Content-Disposition: attachment; filename=Hermanos.xls"); 

$cual=trim($_GET['dia']);
$ordenar=trim($_GET['ord']);
$tipobeca=trim($_GET['be']);
$codigocarrera=trim($_GET['car']);
$codigousuario=trim($_GET['cu']);	

if ($cual=="1") $dia= " DEL DIA"; else $dia= "DE LA SEMANA";
include_once("../conexion.php");
$P = new BaDar;
$P->conectar();
$anio=date("Y");
$beca=mssql_fetch_array($P->consulta("select * from tbutipobeca where codigotipobeca='$tipobeca'"));
$nombrebeca=$beca[1];
if($codigocarrera!="T"){
	$carrera=mssql_fetch_array($P->consulta("select * from carreras where codigocarrera='$codigocarrera'"));
	$nombrecarrera=$carrera[1];
}
else $nombrecarrera="TODAS";
?>
<table width="100%">
<tr><td colspan="6" align="center">
<font size="+2" >UNIVERSIDAD MAYOR REAL Y PONTIFICIA DE SAN FRANCISCO XAVIER DE CHUQUISACA</font></td></tr>
<tr><td align="center" colspan="6"><font size="+2" >Sistema de Gestion de Becas Universitarias "SGBU"</font></td></tr></table><br />
<table border="1" cellpadding="0" cellspacing="0" width="100%" id="f1">
<tr><td colspan="3"><strong>BECA: <? echo htmlentities($nombrebeca) ?></strong></td><td colspan="3" align="right"><strong>CARRERA:  <? echo htmlentities($nombrecarrera) ?></strong></td></tr>
<tr id="tab3" valign="middle">
<td colspan="6"  align="center" bgcolor="#CDDBEB" id="tab3"><strong>NOMINA DE POSTULANTES <? echo $dia ?> </strong></td></tr>
<tr align="center" bgcolor="#CDDBEB"><td><strong>No</strong></td><td><strong>Nombre Completo</strong></td><td><strong>C. U.</strong></td><td><strong>Prom</strong></td><td><strong>Cat.</strong></td><td><strong>Direccion</strong></td></tr>
<? 
if($codigocarrera!="T"){
	if($cual=="1"){
		if($ordenar==1)
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by d.fechahoraregistro");
		else 
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by c.nombrecarrera, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");
	}
	else{
		if($ordenar==1)
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,
 d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by d.fechahoraregistro");
		else 
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");
	}
}
else{

if($cual=="1"){
		if($ordenar==1)
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio'  and u.codigocarrera=c.codigocarrera and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by d.fechahoraregistro");
		else 
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria, d.codigousuario 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by c.nombrecarrera, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");
	}
	else{
		if($ordenar==1)
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,
 d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera  and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by d.fechahoraregistro");
		else 
			$sql=$P->consulta("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera  and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");
	}

}
while($row=mssql_fetch_array($sql)){
++$i;
if($i%2==0) echo "<TR >";
else echo "<TR  bgcolor='#D7D7D7'>";
?> <td><? echo $i ?></td>
<td><? echo htmlentities($row[1]) ?></td>
<td><? echo "'".$row[2]."'" ?></td>
<td><? echo htmlentities($row[3]) ?></td>
<td><? echo htmlentities($row[4]) ?></td>
<?
$dir=mssql_fetch_array($P->consulta("select top 1 direccion from personasdatosactualizables where idpersona='$row[0]'  order by FechaHoraActualizacion desc" ));
$direccion=$dir[0];

?>
<td><? echo htmlentities($direccion) ?></td>
<?
}
?>
</table>
<BR /><br /><br />
<? 

$nombre=mssql_fetch_array($P->consulta("select  ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))) as nombre
from personas p, Usuarios u where u.CodigoUsuario='$codigousuario' and u.idpersona=p.idpersona "));
$persona=htmlentities($nombre[0]);
echo "RESPONSABLE DE REGISTRO<BR> $persona<br><br>";
$hora=date("d/m/Y H:i:s");
echo "Derechos Reservados<br> Inpreso en Fecha: $hora" 
?>