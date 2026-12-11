<?
session_start();
?>
<?
/*nivel
	1=kardista
	2=director
	3=decano
	4=autoridad
*/
if(isset($_GET['cu'])&&isset($_GET['nu'])&&isset($_GET['hu'])){
	//si el tiempo actual es menor o igual al que se mando+60seg es decir +1min
	$segundos = (date('H')*3600)+(date('m')*60)+(date('s'));
	$hus = $_GET['hu']+60;
	//if(($segundos<=$hus)&&($_GET['cu']))
		if(true)
	{		
		include('conexion.php');
		$sql = "SELECT * FROM Usuarios WHERE Llave='".$_GET['cu']."'";
		$consulta = mssql_query($sql);
		if(mssql_num_rows($consulta)>0){
			while ($fconsulta=mssql_fetch_array($consulta)){
				$_SESSION['idusuario'] = $fconsulta['IdPersona'];
				$_SESSION['codusuario'] = $fconsulta['CodigoUsuario'];
				$_SESSION['nivusuario'] = ($_GET['nu']-2008)/1024;
				if ($_SESSION['nivusuario']==4)
					$_SESSION['codusuario']='';
			}
			$_SESSION['valido']="valido";
		}
		else
			$_SESSION['valido'] = "novalido";
		if($_SESSION['valido']=='valido'){
			?>	
			<META HTTP-EQUIV="refresh" CONTENT="0;URL=index.php">
			<? 
		}
	}
	else
		$_SESSION['valido'] = "novalido";
}
else
	$_SESSION['valido'] = "novalido";
	
if($_SESSION['valido']=='novalido'){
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
</div>
</div>
<div id="mainco2">
<h2>Ingreso</h2>
<br><br><br>
<br>
<br>
<p align="center"><strong>
Acceso denegado</strong><br>
<br>
<strong>Consulte con su Administrador de Base Datos</strong></p>
<br><br><br>
<br><br><br>
<br><br><br>
<br>
</div>
</body>
</html>
<?    
}
?>