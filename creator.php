<?php
    /*****************************************************************************
     *                                                                           *
     * PROCESO: GENERAL                                                          *
     * ARCHIVO: creator.php                                                      *
     * FECHA CREACION: 15/09/2008                                                *
     * ULTIMA MODIFICACION: 16/12/2008                                           *
     * TIPO SCRIPT: Ejecucion de tareas (TRANSFORMAR RESULTADOS A FORMATO PDF)   *
     *                                                                           * 
     * DESCRIPCION: Prepara y genera el reporte en formato pdf.                  *
     *                                                                           *
     *****************************************************************************/
//obtenemos la ruta total del script que incluye este archivo
// ejm de salida: /carga_horaria/modules/planesestudios/revision/ejemplo.php
$ruta_script = $_SERVER['PHP_SELF'];
//extraemos el nombre del script ejm de salida: /ejemplo.php
$ult_cadena = strrchr($ruta_script,"/");
//obtenemos la posicion inicial del nombre del script en nuestro ejemplo la 
//posicion de "/" -> "/ejemplo"  
$posicion = strrpos($ruta_script, $ult_cadena);
//obtenemos el path absoluto de nuestro script en nuestro ejemplo
//la salida resultado seria: /carga_horaria/modules/planesestudios/revision
$ruta_absoluta = substr($ruta_script, 0, $posicion);
//obtenemos el numero de apariciones del caracter separador de directorios "/"
// ese numero nos indica la cantidad de directorios que se tiene que salir
// para poder acceder a los directorios contenedores de las librerias
// restamos 1 ya que el conteo incluye la raiz principal 
$num_apariciones = substr_count($ruta_absoluta, "/") - 1;
//obtenemos el numero de caracteres que se deben formar para obtener una cadena
//como la sgte: "../../../../" cadena que permite salir la cantidad de directorios
//padres (numero) calculado anteriormente. para esto se utiliza la sgte formula
//numero de apariciones indica los "/" se multiplica por 2 puesto que para acceder
//al directorio padre se lo realiza con ".." con eso obtenemos la cantidad total de ptos
//y se suma la cantidad de apariciones de "/" y tener el calculo exacto de lo sgte: "../../../"
$num_total = ( $num_apariciones * 2 ) + $num_apariciones ;
//almacenamos en variables las rutas para de los archivos necesarios para la 
//generacion de PDFs
$ruta_lenguaje = "tcpdf/config/lang/eng.php";
$ruta_lib_pdf = "tcpdf/tcpdf.php";
//obtenemos el path de acceso al directorios /carga_horaria ejm salida: "../../../../"
$cad_dir_padre = str_pad("",$num_total,"../",STR_PAD_LEFT);
//concatenamos para obtener el path final de acceso a los archivos necesarios
//para la generación de archivos PDF
$path_acceso_archlenguaje = $cad_dir_padre.$ruta_lenguaje;
$path_acceso_archlib = $cad_dir_padre.$ruta_lib_pdf;
/*echo "resultado: ".$result.$cadena_agregar."<br><br>";
echo "ultima cadena: ".$ult_cadena."<br><br><br>";
echo "resultado2: ".$result.$cadena_dos."<br><br>";
echo "num apariciones: ".$num_apariciones."<br><br>";
echo "ruta: ".$ruta."<br><br>";
echo "cadena tratada: ".strrchr($cadena,"/")."<br><br>";*/

//require_once('../../../libs/tcpdf/config/lang/eng.php');
//require_once($path_acceso_archlenguaje);
//require_once('../../../libs/tcpdf/tcpdf.php');
//require_once($path_acceso_archlib);
require_once("tcpdf/config/lang/eng.php");
require_once("tcpdf/tcpdf.php");

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

var $_HEAD = array();
var $_FOOT = array();
var $_SIGNATURE;
/**
 * Page header
 */
function Header() {
//            	//Logo
//		$this->Image(K_PATH_IMAGES."usfx.gif",10,5,15);
//		//Arial bold 15
//		$this->SetFont(TEXT_FONT,'B',9);
//		//Movernos a la derecha
//		$this->Cell(5);
//		//T�tulo
//                $this->Cell(50,7,ENTITY,0,0,'C');
//                
//                $_fac = (isset($this->_HEAD[FACULTY]))? "FACULTAD DE ".$this->_HEAD[FACULTY]:"&nbsp";
//                $_header = "<table align=\"center\" cellpadding=\"2\"><tr><td colspan='3' style='font-size:12px;'><b>".$this->_HEAD[TITLE]."</b></td></tr><tr><td colspan='3'><b>".$_fac."</b></td></tr><tr><td><b>CARRERA:</b>  ".strtoupper($this->_HEAD[CARRIER])."</td><td><b>MES:</b>  ".strtoupper($this->_HEAD[MONTH])."</td><td><b>GESTI&Oacute;N:</b>  ".$this->_HEAD[YEAR]."</td></tr></table>";
//                // Salida del contenido HTML
//                $this->writeHTML($_header, true, 0, true, 0);

        // Configurar fuentes, color y estilo de linea a la cabecera de la tabla.
        $this->SetFont(TEXT_FONT, "B", 8);
        $this->SetTextColor(22,62,174);
        $this->SetLineStyle(array("width" => 0.1, "cap" => "butt", "join" => "miter", "dash" => 0, "color" => array(174, 174, 174)));

        // Salida del contenido HTML
        $this->writeHTML($this->_HEAD['OTHER'], true, 0, true, 0);
}

/**
 * Page footer
 */
function Footer() {
        
        // Set font Color
        $this->SetTextColor(0,0,0);
        // Position at 3.2 cm from bottom
        $this->SetY(-20);
        if(isset($this->_FOOT['LEGEND'])){
                // Memorias
                $this->SetFont(TEXT_FONT,'I',5);
                 $this->writeHTML($this->_FOOT['LEGEND'], true, 0, true, 0,'L');
                //$this->Cell(0,12,'MEMORIAS: '.$this->_FOOT[LEGEND],0,0,'L');
        }
        // Position at 3.3 cm from bottom
        $this->SetY(-15);
        $signature = '';
        if(isset($this->_FOOT['SIGNATURE'])){
                // Firmas
                //$this->Cell(0,10,$this->_FOOT[SIGNATURE],0,0,'C');
                $this->SetFont(TEXT_FONT,'I',7);
                $this->writeHTML($this->_FOOT['SIGNATURE'], true, 0, true, 0,'C');
        }
        // imprimir o no imprimir pie
        IF ((isset($this->_FOOT['IMPRIMIR'])) && ($this->_FOOT['IMPRIMIR']=='1'))
        {
        // Position at 1.5 cm from bottom       
        $this->SetY(-10);
        $this->SetFont(TEXT_FONT,'I',6);
        
        $fecha_hora = date("d/m/Y H:i:s");
        $this->Cell(0,10,'Fecha: '.$fecha_hora,0,0,'L');
        $this->SetFont(TEXT_FONT,'I',7);
        // Page number
        $this->Cell(0,10,'Pag. '.$this->PageNo().'/'.$this->getAliasNbPages(),0,0,'R');
        }
        // Position at 1.5 cm from bottom
}

/**
 * Function that allow write content into the table
 * @param DAO $dao
 * @param Array $content
 * @param Integer $num_items_pages
 * @param Integer $salto_linea
 */
function writeContentTable($dao, $content, $num_items_pages, $salto_linea)
{
		$flag_foot = 0;
        //Establecemos la cabecera de nuestra tabla
        $bodytable = "<table align=\"center\" border=\"1\" cellpadding=\"2\">";
        //contador de filas de la tabla = registros de la consulta
        $j=0;
        //Numero de campos de la tabla
        $num_fields = $content['NUMFIELDS'];
        //Cantidad de registros = Filas que contendrá la tabla
        $num_registers = $content['NUMITEMS'];
        //Obtenemos en un array el formato que tiene el cuerpo de la tabla. Ejm $BodyFormat[0] -> 
        $BodyFormat = explode('&nbsp;', $content['BODY_FORMAT']);
        if (isset($content['FOOT_FORMAT']))
        {
        	$footFormat = explode('&nbsp;', $content['FOOT_FORMAT']);
        
        	if ( $content['FOOT_FORMAT'] != "" ){
        		$flag_foot = 1;
        	}
        }
        if (isset($content['FOOT_FORMAT']))
        {
        
        	$foot_elements = $content['FOOT_CONTENT'];
        }
             
        $last_register = array();
//        echo "formato del pie de pagina: ".$num_registers;//count($content[FOOT_CONTENT])."<br>";
/*		echo "items por pagina: ".$num_items_pages."<br>";
		echo "numero de registros: ".$num_registers."<br>";*/
//        echo "contador foot_format: ".count($content[FOOT_FORMAT])."<br>";
        if ($num_registers>0){
                for ( $i = 0 ;  $i < $num_registers ; $i++ ){
                        if ( $num_fields  == count($BodyFormat)-1){
                                $datos = $dao->getRow($content['DATA']);
//                                print_r($datos);
                                if ( ($i + 1) == $num_registers && (isset($content['FOOT_FORMAT']))&&count($content['FOOT_FORMAT']) > 0 && $flag_foot == 1 )
                                	$last_register = $datos;
                                else{
                                        $fila = '<tr>';
                                        for($k = 0; $k < $num_fields; $k++){
                                                if ( trim($datos[$k]) == '')
                                                        $fila .= $BodyFormat[$k]."&nbsp;";
                                                else
                                                        $fila .= $BodyFormat[$k].htmlentities($datos[$k]);
                                                        //$fila .= $BodyFormat[$k].html_entity_decode($datos[$k]);
                                        }
                                        $profesor = null;
                                        $fila .= '</td></tr>';
                                        $bodytable .= $fila;
                                }
                        }else
                                die("<div style='border:1px solid #adadad;background:#f9f9f9;padding:5px'><b style='color:red'>ERROR:</b> La cantidad de columnas del formato ingresado no corresponden con las columnas del resultado.<br>VERIFIQUE EN INTENTE NUEVAMENTE.");
                        //$bodytable .= "<tr>$content[BODY_FORMAT]</tr>";
                        $j++;
                        if( $j == $num_items_pages){
                                $bodytable .= "</table>";
                                // Salida del contenido HTML
                                //echo $bodytable;
                                $this->writeHTML($bodytable, true, 0, true, 0,'C');
                                $j=0;
                                // addicionamos pagina
                                $this->AddPage();
                                $this->Ln($salto_linea);
                                $this->SetTextColor(0,0,0);
                                $bodytable = "<table align=\"center\" border=\"1\" cellpadding=\"2\">";
                        }
                }//fin for
        	        		        		        		        		        						
                if ($j != $num_items_pages ){
                        if (isset($foot_elements))
                        {
                		if (( count($foot_elements) > 0  )){
                                $row = "<tr>";
                                while ( list( $key, $value ) = each( $foot_elements ) ){
                                        $row .= $footFormat[$key];
                                        is_string($value) ? $row .= $value : $row .= $last_register[$value];
                                }
                                $row .= "</td></tr>";
                                $bodytable .= $row."</table>";//$content[FOOT_CONTENT]."</table>";
                        }
                        }
                        else
                                $bodytable .= "</table>";
                        // Salida del contenido HTML
                        //echo htmlentities($bodytable);
                        $this->writeHTML($bodytable, true, 0, true, 0,'C');
                }//fin if 
        }else
                die("<div style='border:1px solid #adadad;background:#f9f9f9;padding:5px'><b style='color:red'>IMPORTANTE:</b> No existen elementos registrados para este reporte.");
}

/**
 * Function that allow write content into the table
 * @param DAO $dao
 * @param Array $content
 * @param Integer $num_items_pages
 * @param Integer $salto_linea
 */
function writeContentTableForReports($dao, $content, $num_items_pages, $salto_linea)
{
		$flag_foot = 0;
        //Establecemos la cabecera de nuestra tabla
        $bodytable = "<table align=\"center\" border=\"1\" cellpadding=\"2\">";
        //contador de filas de la tabla = registros de la consulta
        $j=0;
        //Numero de campos de la tabla
        $num_fields = $content[NUMFIELDS];
        //Cantidad de registros = Filas que contendrá la tabla
        $num_registers = $content[NUMITEMS];
        //Obtenemos en un array el formato que tiene el cuerpo de la tabla. Ejm $BodyFormat[0] -> 
        $BodyFormat = split('&nbsp;', $content[BODY_FORMAT]);
        $footFormat = split('&nbsp;', $content[FOOT_FORMAT]);
        if ( $content[FOOT_FORMAT] != "" ){
        	$flag_foot = 1;
        }
        $foot_elements = $content[FOOT_CONTENT];
        $last_register = array();
        if ($num_registers>0){
        		$aux = 0;
        		$bandera = true;
        		$bandera_final = false;
        		$acum_horas_doc = 0;
                for ( $i = 0 ;  $i < $num_registers ; $i++ ){
                        if ( $num_fields  == count($BodyFormat)-1 ){
                        		$datos = ( $i == 0 )? $dao->getRow($content[DATA]) : $datos_next ;
                        		( i+1 < $num_registers )? $datos_next = $dao->getRow($content[DATA]) : $bandera_final = true; 
                                
								if ($anterior_docente_materia == trim($datos[4]).trim($datos[6]) )
									$bandera = true; 
								else{
									if($i == 0){
										if($datos[19]!=0 || $datos[20]!=0 || $datos[21]!=0 || $datos[22]!=0){
											$bandera = false;
											$anterior_docente_materia = trim($datos[4]).trim($datos[6]);
											}
										else
											$bandera = true;
									}
									else{
										$anterior_docente_materia = trim($datos[4]).trim($datos[6]);
										$bandera = false;
									} 
									
								}								

								$acum_horas_doc += (int) $datos[17];
								
                                if ( ($i + 1) == $num_registers && count($content[FOOT_FORMAT]) > 0 && $flag_foot == 1 )
                                	$last_register = $datos;
                                else{
                                        $fila = '<tr>';
                                        for($k = 0; $k < $num_fields; $k++){
                                            if ( trim($datos[$k]) == '')
                                                $fila .= $BodyFormat[$k]."&nbsp;";
                                            else
                                                 if ( $k == 19 || $k == 20 || $k == 21 || $k == 22 ){
															if ( $datos[$k] == 0 )
                                                				$fila .= $BodyFormat[$k]."-";
	                                                		else
																$fila .= $BodyFormat[$k].htmlentities($datos[$k]);	
                                                	/*if ( $bandera ){
														$fila .= $BodyFormat[$k]."-";*/
															
															/*if ( $datos[$k] == 0 )
                                                				$fila .= $BodyFormat[$k]."-";
	                                                		else{
																$fila .= $BodyFormat[$k].htmlentities($datos[$k]);	
																											
															}
														else{
															$fila .= $BodyFormat[$k]."-";
														}
                                                		if ( $datos[$k] == 0 )
                                                			$fila .= $BodyFormat[$k]."-";
                                                		else 
                                                			$fila .= $BodyFormat[$k].htmlentities($datos[$k]);*/
													/*}                                                		
                                                	else
                                                		if ( $datos[$k] == 0 )
                                                			$fila .= $BodyFormat[$k]."-";
                                                		else 
                                                			$fila .= $BodyFormat[$k].htmlentities($datos[$k]);*/
                                                			//$fila .= $BodyFormat[$k].html_entity_decode($datos[$k]);
                                                 }elseif ( ( $k == 18 && trim($datos[6]) != trim($datos_next[6]) ) || $bandera_final ){
                                                 	 $fila .= $BodyFormat[$k].$acum_horas_doc;
                                                 	 $acum_horas_doc = 0;
                                                 }
                                                  else
                                                     $fila .= $BodyFormat[$k].htmlentities($datos[$k]);
                                                     //$fila .= $BodyFormat[$k].html_entity_decode($datos[$k]);
                                        }//fin for
                                        $profesor = null;
                                        $fila .= '</td></tr>';
                                        $bodytable .= $fila;
                                }
                        }else
                                die("<div style='border:1px solid #adadad;background:#f9f9f9;padding:5px'><b style='color:red'>ERROR:</b> La cantidad de columnas del formato ingresado no corresponden con las columnas del resultado.<br>VERIFIQUE EN INTENTE NUEVAMENTE.");
                        //$bodytable .= "<tr>$content[BODY_FORMAT]</tr>";
                        $j++;
                        if( $j == $num_items_pages){
                                $bodytable .= "</table>";
                                // Salida del contenido HTML
                                $this->writeHTML($bodytable, true, 0, true, 0,'C');
                                $j=0;
                                // addicionamos pagina
                                $this->AddPage();
                                $this->Ln($salto_linea);
                                $this->SetTextColor(0,0,0);
                                $bodytable = "<table align=\"center\" border=\"1\" cellpadding=\"2\">";
                        }
                }//fin for
        		        		        		        		        						
                if ($j != $num_items_pages ){
                        if ( count($foot_elements) > 0 ){
                                $row = "<tr>";
                                while ( list( $key, $value ) = each( $foot_elements ) ){
                                        $row .= $footFormat[$key];
                                        is_string($value) ? $row .= $value : $row .= $last_register[$value];
                                }
                                $row .= "</td></tr>";
                                $bodytable .= $row."</table>";//
                        }
                        else
                                $bodytable .= "</table>";
                        // Salida del contenido HTML
                        $this->writeHTML($bodytable, true, 0, true, 0,'C');
                }//fin if 
        }else
            die("<div style='border:1px solid #adadad;background:#f9f9f9;padding:5px'><b style='color:red'>IMPORTANTE:</b> No existen elementos registrados para este reporte.");
}

/**
 * Configura la informacion de referencia del documento como:
 * Titulo, Autoria, Asunto, Palabras clave para la busqueda por Internet
 * $information debe ser creado con los siguientes parametros:
 *     String AUTHOR : Autor o autores.
 *     String TITLE : Titulo del documento.
 *     String SUBJECT : Tema o asunto.
 *     String KEYWORDS : Palabras clave.
 * @param Array $information
 */
function setInformation($information){
        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor($information['AUTHOR']);
        $this->SetTitle($information['TITLE']);
        $this->SetSubject($information['SUBJECT']);
        $this->SetKeywords($information['KEYWORDS']);
}



/**
 * Crea el reporte en formato PDF.
 * @param Array $reportFormat
 * @param Array $content
 * @param DAO $DAO
 * @param Array $information
 * @param Boolean $report
 */
function createReportHTMLData($reportFormat,$content,$information=null,$left_margin=PDF_MARGIN_LEFT,$right_margin=PDF_MARGIN_RIGHT,$top_margin=PDF_MARGIN_TOP,$botom_margin=PDF_MARGIN_BOTTOM){
        $this->_HEAD['OTHER'] = $content['HEAD_FORMAT'];
        $this->_FOOT = $reportFormat['FOOT'];
        if ($information != null && is_array($information)){
                // set document information
                $this->SetInformation($information);
        }

        //set margins
        $this->SetMargins($left_margin, $top_margin, $right_margin, $botom_margin);
        $this->SetHeaderMargin(0);
        //$this->SetFooterMargin(PDF_MARGIN_FOOTER);
        $this->SetFooterMargin(0);
        //set auto page breaks
        //BORRAR COMENTARIO $this->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $this->SetAutoPageBreak(TRUE, $botom_margin);
        //set some language-dependent strings
        //$this->setLanguageArray($l); 

        //Inicializar un documento
        $this->AliasNbPages();

        // Adicionar una pagina
        $this->AddPage();
        $saltoLinea = $reportFormat['MARGIN_HEAD'];
        $nroItemsPage = $reportFormat['NRO_ITEMS_PAGE'];
        $nroItems = $content['NUMITEMS'];
        // ---------------------------------------------------------
        $this->Ln($saltoLinea);
/*$lg = Array();
$lg['a_meta_charset'] = 'UTF-8';
$lg['a_meta_dir'] = 'rtl';
$lg['a_meta_language'] = 'fa';
$lg['w_page'] = 'page';*/

//set some language-dependent strings
//$this->setLanguageArray($lg);
        // Configurar fuentes
  //      $this->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
//set image scale factor
		//$this->setImageScale(PDF_IMAGE_SCALE_RATIO);
			
        $this->SetTextColor(0,0,0);
        $this->SetLineStyle(array("width" => 0.1, "cap" => "butt", "join" => "miter", "dashed" => 1, "color" => array(174, 174, 174)));

        //escribimos en el reporte la tabla con los registros resultantes de la consulta
		
        //$this->writeHTML($content[DATA], true, 0, true, 0);
        //$this->writeHTML('hola',true, false, false, false, '');
         $this->writeHTML($content['DATA'],true, false, true, false, '');
        //Creamos e insertamos el contenido en HTML

        //Close and output PDF document
        $this->Output(date("l dS of F Y h:i:s A")."creator.pdf", "I", "I");
}


/**
 * Crea el reporte en formato PDF.
 * @param Array $reportFormat
 * @param Array $content
 * @param DAO $DAO
 * @param Array $information
 * @param Boolean $report
 */
function createReport($reportFormat,$content,$DAO,$information=null, $report){
        $this->_HEAD['OTHER'] = $content['HEAD_FORMAT'];
        $this->_FOOT = $reportFormat['FOOT'];
        
        if ($information != null && is_array($information)){
                // set document information
                $this->SetInformation($information);
        }

        //set margins
        $this->SetMargins($reportFormat['LEFT_MARGIN'], $reportFormat['TOP_MARGIN'], $reportFormat['RIGHT_MARGIN']);
        $this->SetHeaderMargin(PDF_MARGIN_HEADER);
        //$this->SetFooterMargin(PDF_MARGIN_FOOTER);
        $this->SetFooterMargin(12);
        //set auto page breaks
        //BORRAR COMENTARIO $this->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $this->SetAutoPageBreak(TRUE, 20);
        //set some language-dependent strings
        //$this->setLanguageArray($l); 

        //Inicializar un documento
        $this->AliasNbPages();

        // Adicionar una pagina
        $this->AddPage();
        $saltoLinea = $reportFormat['MARGIN_HEAD'];
        $nroItemsPage = $reportFormat['NRO_ITEMS_PAGE'];
        $nroItems = $content['NUMITEMS'];
        // ---------------------------------------------------------
        $this->Ln($saltoLinea);

        // Configurar fuentes
        //$this->SetFont("courier", "", 7);
        $this->SetTextColor(0,0,0);
        $this->SetLineStyle(array("width" => 0.1, "cap" => "butt", "join" => "miter", "dashed" => 1, "color" => array(174, 174, 174)));

        //escribimos en el reporte la tabla con los registros resultantes de la consulta
		if ( !$report )
        	$this->writeContentTable($DAO, $content, $nroItemsPage, $saltoLinea);
        else
        	$this->writeContentTableForReports($DAO, $content, $nroItemsPage, $saltoLinea);
        //Creamos e insertamos el contenido en HTML

        //Close and output PDF document
        $this->Output(date("l dS of F Y h:i:s A")."creator.pdf", "I", "I");
}
}

//============================================================+
// FIN DEL ARCHIVO
//============================================================+
?>
