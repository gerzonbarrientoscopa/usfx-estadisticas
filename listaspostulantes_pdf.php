<? 
define('FPDF_FONTPATH','font/');
//require('WriteTag.php');
 require('mc_tablebu.php'); 
$pdf=new PDF_MC_Table('P','mm','Letter');
	$pdf->Open();
	$pdf->AliasNbPages();
	$pdf->SetFont('courier','',9);
	$pdf->AddPage();
	$pdf->SetFont('Times','B',11);	
	$pdf->Ln(3);
	$pdf->Cell(0,5,'ESTADISTICA DE APROBADOS, REPROBADOS Y ABANDONOS',0,0,'C');
	$pdf->Ln(20);
	
	include("../conexion.php");
	$P = new BaDar;
	$P->conectar();
	$anio=date("Y");
	$cual=$_GET['dia'];
	$ordenar=$_GET['ord'];
	$tipobeca=$_GET['be'];
	$codigocarrera=$_GET['car'];
	$codigousuario=$_GET['cu'];	
	
	$beca=mssql_fetch_array($P->consulta("select * from tbutipobeca where codigotipobeca='$tipobeca'"));
	$nombrebeca=$beca[1];
	
	if($codigocarrera!="T"){
		$carrera=mssql_fetch_array($P->consulta("select * from carreras where codigocarrera='$codigocarrera'"));
		$nombrecarrera=$carrera[1];
	}
	else $nombrecarrera="TODAS"; 
	
	$pdf->SetFont('Arial','B',11);
	$pdf->SetWidths(array(95,95));
	$pdf->SetAligns(array('L','R'));
	$pdf->Row(array('BECA: '.$nombrebeca,'CARRERA: '.$nombrecarrera));
	$pdf->SetWidths(array(10,55,22,16,10,77));
	$pdf->SetAligns(array('C','C','C','C','C','C'));

	$pdf->Row(array('Nro.','Nombre Completo','C. U.','Prom.', 'Cat.','Direccion del Universitario'));
	$pdf->SetFont('Arial','',11);
	if($codigocarrera!="T"){
		if($cual==1){
			if($ordenar==1){
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by d.fechahoraregistro");
			}
			else{
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by c.nombrecarrera, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");
			}
		}
		else{
			if($ordenar==1){
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,
 d.promedio, d.categoria
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by d.fechahoraregistro");
			}
			else{
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera' and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");		
			}
		}
}
else{

if($cual==1){
			if($ordenar==1){
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera  and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by d.fechahoraregistro");
			}
			else{
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera  and d.codigotipobeca='$tipobeca' and (datepart(d,d.fechahoraregistro)=datepart(d,getdate())) order by c.nombrecarrera, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");
			}
		}
		else{
			if($ordenar==1){
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,
 d.promedio, d.categoria
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera  and d.codigotipobeca='$tipobeca' and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by d.fechahoraregistro");
			}
			else{
				$sql_hab=mssql_query("select p.idpersona, ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))),u.cu,  d.promedio, d.categoria 
from universitarios u, tbudatosbeca d, personas p, carreras c
where p.idpersona=u.idpersona and u.idpersona=d.idpersona and u.cu=d.cu and d.gestionacademica='$anio' and u.codigocarrera=c.codigocarrera and u.codigocarrera='$codigocarrera'  and 
d.fechahoraregistro between (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate())-6)/7*7,6)) 
and (SELECT DATEADD(DAY,DATEDIFF(day,0,(getdate()))/7*7,6)) order by ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' ')))");		
			}
		}

}
	$i=0;
	while($datos=mssql_fetch_array($sql_hab)){
	$pdf->SetAligns(array('C','J','C','C','C','J'));
	$dir=mssql_fetch_array($P->consulta("select top 1 direccion from personasdatosactualizables where idpersona='".$datos[0]."'  order by FechaHoraActualizacion desc" ));
	$direccion=$dir[0];
       $pdf->Row(array(++$i,($datos[1]),$datos[2],($datos[3]),($datos[4]), ($direccion)));
    }
	$nombre=mssql_fetch_array($P->consulta("select  ltrim(rtrim(isnull(p.paterno,' '))+' '+ rtrim(isnull(p.materno,' '))+' '+rtrim(isnull(p.nombres,' '))) as nombre
from personas p, Usuarios u where u.CodigoUsuario='$codigousuario' and u.idpersona=p.idpersona "));
$persona=$nombre[0];

$pdf->Ln(10);	
$pdf->Cell(150,10," $persona",0,'C');
$pdf->Cell(150,10,"      Aurora Cuellar M.",0,'C');
$pdf->Ln(1);
$pdf->Cell(150,15,"     RESP. DE REGISTRO",0,'C');
$pdf->Cell(150,15,"JEF@ DE BIENESTAR",0,'C');
$pdf->Output();
?>