<?php
session_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
<body>
<div id="pagewidth">
<div id="header"> 
	<div class="title">
    <img src="images/titulo.gif" width="634" height="70">    </div>
   <?
   if(isset($_SESSION['valido']) && $_SESSION['valido']=='valido'){
   ?> 
<div id="menu2">
<ul>

<li><a href="menumercosur.php" target="leftFrame"><span>MERCOSUR</span></a></li>
<li><a href="menuEgresados.php" target="leftFrame"><span>Titulados</span></a></li>
<!--<li><a href="menuotrosdatos.php" target="leftFrame"><span>Otros</span></a></li>-->
<li><a href="menuadmision.php" target="leftFrame"><span>Admisi&oacute;n</span></a></li>
<li><a href="menunuevos.php" target="leftFrame"><span>Nuevos</span></a></li>
<li><a href="menucalificacion.php" target="leftFrame"><span>Calificaci&oacute;n</span></a></li>
<li><a href="menuprogramacion.php" target="leftFrame"><span>Programaci&oacute;n</span></a></li>
<li><a href="nemumatriculas.php" target="leftFrame"><span>Matr&iacute;culas</span></a></li>
<li><a href="menuinicio.php" target="leftFrame"><span>Inicio</span></a></li>
</ul>
</div>
<?
}
?>
</div>
</div>
</body>
</html>