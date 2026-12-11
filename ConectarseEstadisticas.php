<?php 
function ConectarseEstadisticas() 
{ 
   if (!($link=mssql_connect("172.17.1.20","usrweb","an0n1m0"))) 
   { 
      echo "Error conectando al Servidor de base de datos."; 
      exit(); 
   } 
   if (!mssql_select_db("Estadisticas",$link)) 
   { 
      echo "Error seleccionando la base de datos."; 
      exit(); 
   } 
   return $link; 
} 
?>