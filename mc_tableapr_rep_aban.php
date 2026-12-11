<?php
require('fpdf.php');
class PDF_MC_Table extends FPDF{
var $widths;
var $aligns;
var $encab;
var $B;
var $I;
var $U;
var $HREF;
//DESDE AQUI AUMENTADO
function PDF($orientation='L',$unit='mm',$format='A4'){
    //Llama al constructor de la clase padre
    $this->FPDF($orientation,$unit,$format);
    //Iniciación de variables
    $this->B=0;
    $this->I=0;
    $this->U=0;
    $this->HREF='';
}
function convierteHTML($html){
    //Intérprete de HTML
    $html=str_replace("\n",' ',$html);
    $a=preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
    foreach($a as $i=>$e)    {
        if($i%2==0)        {
            //Text
            if($this->HREF)
                $this->PutLink($this->HREF,$e);
            else
                $this->Write(5,$e);
        }
        else{
            //Etiqueta
            if($e{0}=='/')
                $this->CloseTag(strtoupper(substr($e,1)));
            else{
                //Extraer atributos
                $a2=explode(' ',$e);
                $tag=strtoupper(array_shift($a2));
                $attr=array();
                foreach($a2 as $v)
                    if(ereg('^([^=]*)=["\']?([^"\']*)["\']?$',$v,$a3))
                        $attr[strtoupper($a3[1])]=$a3[2];
                $this->OpenTag($tag,$attr);
            }
        }
    }
}

function OpenTag($tag,$attr){
    //Etiqueta de apertura
    if($tag=='B' or $tag=='I' or $tag=='U')
	       $this->SetStyle($tag,true);
    if($tag=='A')
        $this->HREF=$attr['HREF'];
    if($tag=='BR')
        $this->Ln(5);
}

function CloseTag($tag){
    //Etiqueta de cierre
    if($tag=='B' or $tag=='I' or $tag=='U')
        $this->SetStyle($tag,false);
    if($tag=='A')
        $this->HREF='';
}

function SetStyle($tag,$enable){
    //Modificar estilo y escoger la fuente correspondiente
    $this->$tag+=($enable ? 1 : -1);
    $style='';
    foreach(array('B','I','U') as $s)
        if($this->$s>0)
            $style.=$s;
    $this->SetFont('',$style);
}
function PutLink($URL,$txt){
    //Escribir un hiper-enlace
    $this->SetTextColor(0,0,255);
    $this->SetStyle('U',true);
    $this->Write(5,$txt,$URL);
    $this->SetStyle('U',false);
    $this->SetTextColor(0);
}
//HASTQ AQUI
function Header(){
	$this->MarDer=12; $this->MarIzq=12;
	$this->SetMargins($this->MarIzq,5,$this->MarDer);	
//$this->Image('img/usfx.jpg',180,10,16,0,'','http://www.usfx.info');
	//$this->Image('img/cepi.jpg',25,10,20,0,'','http://posgrado.usfx.edu.bo');
	$this->Ln(3);
    $this->SetFont('helvetica','B',10);
	//$this->MultiCell(180,5,'Centro de Estudios de Posgrado e Investigación',1,'C',0);
	$this->Cell(0,5,'Universidad Mayor, Real y Pontificia de San Francisco Xavier',0,1,'C');
	$this->Cell(0,5,'de Chuquisaca',0,1,'C');
//	$this->Cell(0,5,'hola',0,1,'C');
//	$this->Cell(40);
/*	$this->SetFont('Helvetica','B',12);
	$this->Cell(0,5,$this->encab[0],0,1,'C');  // Kardex Académico*/
	$this->Cell(0,0.5,'','TB',1,'C');
	
	$this->Ln(1);
	
	$this->SetFont('Times','B',13);	
	$this->Ln(3);
	$this->Cell(0,5,'ESTADISTICA DE APROBADOS, REPROBADOS Y ABANDONOS',0,0,'C');
	$this->Ln(10);
	
	$this->SetFont('Arial','B',10);
	$this->SetWidths(array(85,50,50));
	$this->SetAligns(array('L','L'),'L');
//
	$this->Cell(0,5,$this->encab[0],0,1,'L');
	$this->Cell(0,5,$this->encab[1],0,1,'L');
	$this->Cell(0,5,$this->encab[2],0,0,'L');
	$this->Ln(10);
	
	$this->SetFont('Arial','B',6);
	$this->SetWidths(array(8,40,9,9,50,30,10,10,10,10,10,10,10,10,10,10,10,10));
	$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));
	$this->Row(array('Nro.','Asignatura','Curso','Grupo', 'Docente','Categ.', 'Prog Mas','Prog Fem','Prog','Apr Mas','Apr Fem','Apr','Rep Mas','Rep Fem','Rep','Aban Mas','Aban Fem','Aban'));

}

//Pie de página
function Footer(){
    //Posición: a 1,5 cm del final	
	$fecha=date("Y-m-d H:i:s");
    $this->SetY(-10);
	$this->Cell(0,0,'',1,1,'C');
    //Arial italic 8
    $this->SetFont('Helvetica','I',6);
    //Número de página
    $this->Cell(0,5,'Página '.$this->PageNo().'/{nb}',0,0,'L');
	$this->SetFont('Helvetica','B',6);
	$this->Cell(0,5,'CopyRight ® 2009 DTIC '.$fecha,0,1,'R');	
}

function SetWidths($w){
    //Set the array of column widths
    $this->widths=$w;
}

function SetEncab($e){
    //Set the array of column widths
    $this->encab=$e;
}
function SetAligns($a){
    //Set the array of column alignments
    $this->aligns=$a;
}
function Row($data){
    //Calculate the height of the row
    $nb=0;
    for($i=0;$i<count($data);$i++)
        $nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
    $h=5*$nb;
    //Issue a page break first if needed
    $this->CheckPageBreak($h);
    //Draw the cells of the row
    for($i=0;$i<count($data);$i++){
        $w=$this->widths[$i];
        $a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
        //Save the current position
        $x=$this->GetX();
        $y=$this->GetY();
        //Draw the border
        $this->Rect($x,$y,$w,$h);
        //Print the text
        $this->MultiCell($w,5,$data[$i],0,$a);
        //Put the position to the right of the cell
        $this->SetXY($x+$w,$y);
    }
    //Go to the next line
    $this->Ln($h);
}
function CheckPageBreak($h){
    //If the height h would cause an overflow, add a new page immediately
    if($this->GetY()+$h>$this->PageBreakTrigger)
        $this->AddPage($this->CurOrientation);
}

function NbLines($w,$txt){
    //Computes the number of lines a MultiCell of width w will take
    $cw=&$this->CurrentFont['cw'];
    if($w==0)
        $w=$this->w-$this->rMargin-$this->x;
    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
    $s=str_replace("\r",'',$txt);
    $nb=strlen($s);
    if($nb>0 and $s[$nb-1]=="\n")
        $nb--;
    $sep=-1;
    $i=0;
    $j=0;
    $l=0;
    $nl=1;
    while($i<$nb){
        $c=$s[$i];
        if($c=="\n"){
            $i++;
            $sep=-1;
            $j=$i;
            $l=0;
            $nl++;
            continue;
        }
        if($c==' ')
            $sep=$i;
        $l+=$cw[$c];
        if($l>$wmax){
            if($sep==-1){
                if($i==$j)
                    $i++;
            }
            else
                $i=$sep+1;
            $sep=-1;
            $j=$i;
            $l=0;
            $nl++;
        }
        else
            $i++;
    }
    return $nl;
}

}
?>