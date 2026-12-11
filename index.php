<?php
session_start();
?>
<?php
//if($_SESSION['valido']=='valido'){
if(1==1){
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">
<html>
<head>
<title>San Francisco Xavier en Cifras</title>
<link rel="shortcut icon" href="images/esc.png"/>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<frameset rows="118,*" cols="*" frameborder="NO" border="0" framespacing="0">
  <frame src="principal1.php" name="topFrame" scrolling="NO" noresize >
  <frameset rows="*,1,1" cols="187,837" framespacing="0" frameborder="no" border="0">
    <frame src="menuinicio.php" name="leftFrame" scrolling="NO" noresize>
    <frame src="cuerpo1.php" name="mainFrame">  
</frameset>
<noframes>
<body>
</body>
</noframes>
</html>
<?php
}
else echo "no";
?>