<?php
include("coneccion.php");
define('FPDF_FONTPATH','font/');
//require('WriteTag.php');
 require('mc_tableapr_rep_aban.php'); 



	$conectar=coneccion();
	//$anio=date("Y");
	$codigocarrera=$_GET["codigocarrera"];
	$gestionacademica=$_GET["gestionacademica"];
	$codigomodalidadcurso=$_GET["codigomodalidadcurso"];

	$sql="select nombrecarrera,nombremodalidadcurso from carreras c, modalidadescursos mc
	 where codigocarrera='$codigocarrera'
	 and codigomodalidadcurso='$codigomodalidadcurso'";
	 
	
	$ejecutar=mssql_query($sql);
	$carrera=mssql_fetch_array($ejecutar);

	$nombrecarrera=$carrera[0];
	$nombremodalidadcurso=$carrera[1];


$pdf=new PDF_MC_Table('L','mm','Letter');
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


$sql="select a.*,
nombrecateoriaDocente=case codigocondicionlaboral  when 'DCS' THEN 'SUPLENTE'
when 'TIT' THEN 'TITULAR'
when 'DCF' THEN 'CONTRATO FIJO'
when 'DCC' THEN 'CONTRATO CONTINUO'
when 'inV' THEN 'INVITADO'
ELSE 'AD-HONOREN O NO DECLARADO'
END, codigocondicionlaboral

from Apr_Rep_aba_DocentesMateriaGrupo  a left join [172.17.1.30].rrhh.dbo.vcargashorarias d
on (a.codigocarrera=d.codigocarrera
and a.idpersona collate modern_spanish_ci_as=d.idpersona
and a.siglamateria collate modern_spanish_ci_as=d.siglamateria
AND A.GRUPO collate modern_spanish_ci_as=D.GRUPO
AND D.TIPOGRUPO='T'
)

where a.codigocarrera='$codigocarrera' and a.gestionacademica='$gestionacademica' and a.codigomodalidadcurso='$codigomodalidadcurso'
order by a.curso,a.siglamateria, a.grupo";
//echo $sql;
$datos=mssql_query($sql,coneccionestadisticas());

/*	$pdf->SetFont('Arial','B',10);
	$pdf->SetWidths(array(85,50,50));
	$pdf->SetAligns(array('L','L'),'L');
	$pdf->Row(array('CARRERA: '.$nombrecarrera,'Gestion:'.$gestionacademica,'Modalidad Curso:'.$codigomodalidadcurso));
	$pdf->Ln(10);
	
	
	$pdf->SetWidths(array(10,50,10,10,60,12,12,12,12));
	$pdf->SetAligns(array('C','C','C','C','C','C','C','C','C'));
	$pdf->Row(array('Nro.','Asignatura','Curso','Grupo', 'Docente','Prog.','Apr.','Rep.','Aban.'));*/
	$pdf->SetFont('Arial','',7);
	$i=0;

	while($fdatos=mssql_fetch_array($datos)){
		$pdf->SetAligns(array('C','L','C','C','L','C','C','C','C','C'));
    	$pdf->Row(array(++$i,$fdatos["NombreMateria"],$fdatos["Curso"],
			$fdatos["Grupo"],
			$fdatos["NombreDocente"],
			$fdatos["nombrecateoriaDocente"],
			$fdatos["ProgramadosMas"],
            $fdatos["ProgramadosFem"],
            $fdatos["Programados"],
			$fdatos["AprobadosMas"],
            $fdatos["AprobadosFem"],
            $fdatos["Aprobados"],
			$fdatos["ReprobadosMas"],
            $fdatos["ReprobadosFem"],
            $fdatos["Reprobados"],
            $fdatos["AbandonosMas"],
            $fdatos["AbandonosFem"],
			$fdatos["Abandonos"]));
    }
$pdf->Output();
?>