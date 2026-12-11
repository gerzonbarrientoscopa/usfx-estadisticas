<?php 
function ConectarseEstadisticas() 
{ 
   if (!($link=mssql_connect("","",""))) 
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