<?php
session_start();
ini_set('memory_limit', '-1'); 
  DEFINE('ENTITY','U.M.R.P.S.F.X.CH.');
   // DEFINE('TEXT_FONT','helvetica');
	DEFINE('TEXT_FONT','courier');
?>
<?php 
require_once('creator.php');
extract($_REQUEST);
  define('NAME_REPORT','kardex conglomerado');
    /*$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
    $nombremes = $meses[$mes];
    $fechainicio = trim("01/".(((Integer)$mes)+1)."/".$anio)." 00:00:00";*/
    $INFORMATION = array('AUTHOR'=>'Lyliana Calero', 'TITLE'=>NAME_REPORT,'SUBJECT'=>'kardex conglomerado', 'KEYWORDS'=>'Kardex rrhh, certificado');
    // Formato de la cabecera del contenido de la tabla de reportes
    $HEAD_INFORMATION = "";
    $TABLEHEAD_FORMAT = " ";

    $TABLEHEAD_FORMAT .= "";
    $TABLEBODY_FORMAT = " ";
    $TABLE_FOOT_FORMAT = "";

    
    $foot_disposition = array();
    
	if (isset($_POST['datos'])) $datos=$_POST['datos']; else $datos='';
	$tabla=urldecode($datos);
	//echo $tabla;
	//$tabla='hola';
	$CONTENT = array('HEAD_FORMAT'=>$TABLEHEAD_FORMAT,'BODY_FORMAT'=>$TABLEBODY_FORMAT,'DATA'=>$tabla,'FOOT_FORMAT'=>$TABLE_FOOT_FORMAT,'FOOT_CONTENT'=>$foot_disposition,'NUMFIELDS'=>0,'NUMITEMS'=>0);
		 
    
    // Configuramos el pie de pagina
    $_SIGNATURE = '';
    $REPORT_FOOT = array('SIGNATURE'=>$_SIGNATURE,'IMPRIMIR'=>'1');
    $REPORT_FORMAT = array('MARGIN_HEAD'=>0,'FOOT'=>0,'NRO_ITEMS_PAGE'=>1);

    // crear un nuevo documento
    //$pdf = new MYPDF('L', PDF_UNIT, array(216,330), true);
  $pdf = new MYPDF('L', PDF_UNIT, 'FOLIO', true,'UTF-8', false);
    // Obtenemos el reporte
  $pdf->SetFont("helvetica", "", 9);
    
 $pdf->createReportHTMLData($REPORT_FORMAT,$CONTENT,$INFORMATION,5,5, 10,10);
    
	$CONTENT = array('HEAD_FORMAT'=>$TABLEHEAD_FORMAT,'BODY_FORMAT'=>$TABLEBODY_FORMAT,'DATA'=>$tabla,'FOOT_FORMAT'=>$TABLE_FOOT_FORMAT,'FOOT_CONTENT'=>$foot_disposition,'NUMFIELDS'=>0,'NUMITEMS'=>0);
		 
    
    // Configuramos el pie de pagina
    $_SIGNATURE = '';
    $REPORT_FOOT = array('SIGNATURE'=>$_SIGNATURE,'IMPRIMIR'=>'1');
    $REPORT_FORMAT = array('MARGIN_HEAD'=>0,'FOOT'=>0,'NRO_ITEMS_PAGE'=>1);

    // crear un nuevo documento
    //$pdf = new MYPDF('L', PDF_UNIT, array(216,330), true);
  $pdf = new MYPDF('L', PDF_UNIT, 'FOLIO', true,'UTF-8', false);
    // Obtenemos el reporte
  $pdf->SetFont("arial", "", 12);
    
 $pdf->createReportHTMLData($REPORT_FORMAT,$CONTENT,$INFORMATION,5,5, 10,10);
    