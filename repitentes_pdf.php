<? 
include("coneccion.php");
define('FPDF_FONTPATH','font/');
//require('WriteTag.php');
 require('mc_table_repitentes.php'); 


	$conectar=coneccion();
	$anio=date("Y");
	$codigocarrera=$_GET[codigocarrera];
	$gestionacademica=$_GET[gestionacademica];
	$codigomodalidadcurso=$_GET[codigomodalidadcurso];

	$sql="select nombrecarrera,nombremodalidadcurso from carreras c, modalidadescursos mc
	 where codigocarrera='$codigocarrera'
	 and codigomodalidadcurso='$codigomodalidadcurso'";
	// echo $sql;
	$ejecutar=mssql_query($sql);
	$carrera=mssql_fetch_array($ejecutar);
	$nombrecarrera=$carrera[0];
	$nombremodalidadcurso=$carrera[1];

$pdf=new PDF_MC_Table('P','mm','Letter');
	$pdf->SetEncab(array('Carrera: '.$nombrecarrera,'Gestion Academica: '.$gestionacademica,'Modalidad Curso: '.$nombremodalidadcurso));
	$pdf->Open();
	$pdf->AliasNbPages();
	$pdf->SetFont('courier','',9);

	$pdf->AddPage();
/*	$pdf->SetFont('Times','B',11);	
	$pdf->Ln(3);
	$pdf->Cell(0,5,'ESTADISTICA DE APROBADOS, REPROBADOS Y ABANDONOS',0,0,'C');
	$pdf->Ln(10);
	*/

	$sql="Select * 
from Repetidaspormateria 
where codigocarrera='$codigocarrera' 
and gestionacademica='$gestionacademica' 
and codigomodalidadcurso='$codigomodalidadcurso'
order by curso, nombremateria";
//	echo $sql;
	$datos=mssql_query($sql,coneccionestadisticas())	;
/*	
	$pdf->SetFont('Arial','B',10);
	$pdf->SetWidths(array(85,50,50));
	$pdf->SetAligns(array('L','L'),'L');
	$pdf->Row(array('CARRERA: '.$nombrecarrera,'Gestion:'.$gestionacademica,'Modalidad Curso:'.$codigomodalidadcurso));
	$pdf->Ln(10);
	
	
	$pdf->SetWidths(array(10,50,10,10,60,12,12,12,12));
	$pdf->SetAligns(array('C','C','C','C','C','C','C','C','C'));
	$pdf->Row(array('Nro.','Asignatura','Curso','Grupo', 'Docente','Prog.','Apr.','Rep.','Aban.'));*/
	$pdf->SetFont('Arial','',9);
	$i=0;

	while($fdatos=mssql_fetch_array($datos)){
		$pdf->SetAligns(array('C','L','L','C','C','C','C'));
//		$pdf->Row(array(++$i,0,0,0,0));
    	$pdf->Row(array(++$i,trim($fdatos[SiglaMateria]),trim($fdatos[NombreMateria]),$fdatos[NumeroPlanEstudios],$fdatos[Curso],$fdatos[Repetidas],$fdatos[Frecuencia]));
    }
$pdf->Output();
?>