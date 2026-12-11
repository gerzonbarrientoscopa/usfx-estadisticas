<?php
	include ("coneccion.php");
	$conectar=coneccion();
	
	$url = explode("?",$_SERVER['HTTP_REFERER']);
	$pag_referida=$url[0];
	$redir=$pag_referida;
	$sacar=explode("/",$redir);
	$direccion=$sacar[count($sacar)-1];
	if ($direccion=='repitentes.php')
		$tabla='RepetidasPorMateria';
	else 
		$tabla='Apr_Rep_aba_DocentesMateriaGrupo';
	
	
	if (isset($_GET["codigocarrera"]))
		$codigocarrera=$_GET["codigocarrera"];
	else
		$codigocarrera=$_POST["codigocarrera"];
	$gestionacademica=$_POST["gestionacademica"];
	$codigomodalidadcurso=$_POST["codigomodalidadcurso"];
//	echo $codigocarrera.' '.$gestionacademica.'  '.$codigomodalidadcurso;
	
	// lista de carreras
	if ($_SESSION['codusuario']!='')
	{
				$sql="Select * from carreras c, ConfiguracionesUsuariosCarreras cu
		where c.codigocarrera=cu.codigocarrera
		and codigousuario='".$_SESSION['codusuario']."'
		order by nombrecarrera";
	}
	else
	{
		$sql="Select * from carreras c where codigoestadocarrera='v' order by nombrecarrera";
	}
	$carreras=mssql_query($sql);

	// lista de gestiones
	$sql="Select distinct rtrim(GestionAcademica) as GestionAcademica,
				semestre=case when len(gestionacademica)=4 then 0 else substring(gestionacademica,1,1) end, 
				gestion=case when len(gestionacademica)=4 then gestionacademica else substring(gestionacademica,3,4) end 
				from estadisticas.dbo.$tabla 
				where codigocarrera='$codigocarrera'
				order by gestion desc ,semestre desc";
//	echo $sql;
	$gestiones=mssql_query($sql);

	// lista de modalidades
	$sql="select distinct rtrim(ca.CodigoModalidadCurso) as CodigoModalidadCurso, NombreModalidadCurso
	from estadisticas.dbo.$tabla ca, modalidadescursos mc
	where ca.codigomodalidadcurso=mc.codigomodalidadcurso
	and ca.gestionacademica='$gestionacademica'
	and codigocarrera='$codigocarrera'
	and modalidadtitulacion=0";
//	echo $sql;
	$modalidades=mssql_query($sql);
				
				



 ?>

<form name="formulario" method="post">
<table width="70%" cellpadding="0" cellspacing="5" align="left" border="0">
  <tr>
    <td width="22%"><strong>Carrera:</strong></td>
    <td width="78%"><select name="codigocarrera" onchange="this.form.submit()">
      <option value="0" selected >Elegir Carrera.. </option>
      <?php while ($fcarreras=mssql_fetch_array($carreras))
			{
				echo "<option value=$fcarreras[CodigoCarrera] ";
					if ($codigocarrera==$fcarreras["CodigoCarrera"])
						echo "selected";
					
				
				echo ">$fcarreras[NombreCortoCarrera]</option>";
			}
		?>
    </select></td>
  </tr>
  <tr>
    <td><strong>Gestion:</strong></td>
    <td><select name="gestionacademica" onchange="this.form.submit()">
      <option value="0" selected >Elegir Gestion.. </option>
      <?php while ($fgestiones=mssql_fetch_array($gestiones))
			{
				echo "<option value=$fgestiones[GestionAcademica] ";
					if ($gestionacademica==$fgestiones["GestionAcademica"])
						echo "selected";
					
				
				echo ">$fgestiones[GestionAcademica]</option>";
			}
		?>
    </select></td>
  </tr>
  <tr>
    <td><strong>Modalidad Curso:</strong></td>
    <td><select name="codigomodalidadcurso"   >
      <option value="0" selected >Elegir Modalidad.. </option>
      <?php while ($fmodalidades=mssql_fetch_array($modalidades))
			{
				echo "<option value=$fmodalidades[CodigoModalidadCurso] ";
					if ($codigomodalidadcurso==$fmodalidades["CodigoModalidadCurso"])
						echo "selected";
					
				
				echo ">$fmodalidades[NombreModalidadCurso]</option>";
			}
		?>
    </select></td>
  </tr>
</table>
<br />
<br />
		<br />
		<br />
  <input type="submit" name="accion" value="Procesar Datos" />
</form>
