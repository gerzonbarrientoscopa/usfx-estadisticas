<?php
	extract($_GET);
	extract($_POST);
    include("conexion.php");
    $link=conexion();

    if (isset($codigoCarrera)) {
		$datos=explode('-',$codigoCarrera);
		$carrera = $datos[0];
		$sede =$datos[1];
	}
	else
	{
		$carrera=0;
		$sede='0';
	}
	if (!isset($gestionAcademica)) { $gestionAcademica = '';}
	if (!isset($codigoModalidadCurso)) { $codigoModalidadCurso = '';}
    //	echo $codigocarrera.' '.$gestionacademica.'  '.$codigomodalidadcurso;
	
	// lista de carreras
	$strSql="SELECT c.CodigoCarrera,NombreCortoCarrera = NombreCortoCarrera +'('+ NombreSede+')', s.CodigoSede
             FROM  Carreras c,carrerasSedes cs,  sedes s
             WHERE c.codigocarrera=cs.codigocarrera
                AND cs.codigoSede=s.codigoSede
            ORDER BY  NombreCortoCarrera";
		$res=mssql_query($strSql,$link); 

		


    // lista de modalidades
    $sql="SELECT distinct p.CodigoModalidadCurso, mc.NombreModalidadCurso
        FROM  Programaciones p
            inner join ModalidadesCursos mc on (p.CodigoModalidadCurso = mc.CodigoModalidadCurso)
            INNER JOIN universitarios u on (p.cu=u.cu)
        WHERE p.CodigoCarrera = '" . $carrera . "' 
        and mc.ModalidadTitulacion = 0
        and p.codigosede = '$sede'
        ";
    $modalidades=mssql_query($sql, $link);
	// lista de gestiones
	$sql="SELECT distinct GestionAcademica,
				semestre=case when len(GestionAcademica)=4 then 0 else substring(GestionAcademica,1,1) end, 
				gestion=case when len(GestionAcademica)=4 then GestionAcademica else substring(GestionAcademica,3,4) end 
		FROM  Programaciones p, universitarios u
		WHERE p.codigocarrera = '" . $carrera . "' and CodigoModalidadCurso = '" . $codigoModalidadCurso . "'
                and p.cu=u.cu and p.codigoSede='$sede'
		ORDER BY gestion desc ,semestre desc";
	//echo $sql;
	$gestiones=mssql_query($sql, $link);
 ?>
<link rel="stylesheet" href="style.css" type="text/css">
<div id="maincol">
    <h2> <strong>Aprobados, Reprobados y Abandonos por Gesti&oacute;n, Modalidad y Materia --- Formulario A-4</strong></h2>
    <form name="formulario" method="post">
        <table width="100%" cellpadding="0" cellspacing="5" align="left" border="0">
              <tr>
                  <td width="22%"><strong>Carrera:</strong></td>
                  <td width="78%">
                 <select name='codigoCarrera' onChange='this.form.submit()' >
		                <option value='0'>Elegir Carrera..</option>
                        <?php
		                while ($filas=mssql_fetch_array($res)){
			                echo "<option value='".$filas['CodigoCarrera']."-".$filas['CodigoSede']."'";
            			    if (trim($filas["CodigoCarrera"]).'-'.trim($filas["CodigoSede"])==$carrera.'-'.$sede){ echo " selected ";}
			                    echo ">".$filas['NombreCortoCarrera']."</option>";
	                    }
                        ?>
		            </select>
                     
                  </td>
              </tr>
            <tr>
                <td><strong>Modalidad Curso:</strong></td>
                <td>
                    <select name="codigoModalidadCurso" onchange="this.form.submit()">
                        <option value="0" selected >Elegir Modalidad...</option>
                        <?php
                            while ($fmodalidades=mssql_fetch_array($modalidades)){
                                echo "<option value='" . $fmodalidades["CodigoModalidadCurso"] . "'";
                                if ($codigoModalidadCurso == $fmodalidades["CodigoModalidadCurso"])
                                    echo "selected";
                                echo ">" . $fmodalidades["NombreModalidadCurso"] . "</option>";
                            }
                        ?>
                    </select></td>
            </tr>
            <tr>
                <td><strong>Gestion:</strong></td>
                <td>
                    <select name="gestionAcademica">
                        <option value="0" selected >Elegir Gestion.. </option>
                        <?php
                            while ($fgestiones=mssql_fetch_array($gestiones)){
                                echo "<option value='" . trim($fgestiones[GestionAcademica]) . "'";
                                    if ($gestionAcademica == trim($fgestiones["GestionAcademica"]))
                                        echo "selected";
                                echo ">" . $fgestiones["GestionAcademica"] . "</option>";
                            }
                        ?>
                    </select>
                </td>
          </tr>
        </table>
        <br />
        <input type="submit" name="accion" value="Procesar Datos" />
    </form>
    <?php
        if (isset($accion) and  $accion== "Procesar Datos") {
            $strSql = "exec EST_AprobadoReprobadosAbandonosCarrera " . $carrera . ", '" . $gestionAcademica . "', " . "'" . $codigoModalidadCurso . "','".$sede."', 1 ";
            //echo $strSql;
            $resultado  = mssql_query($strSql, $link)
            ?>
            <table border="1" cellpadding="0" width="98%" bgcolor="#FFFFFF" align="center" bordercolor="#666666" cellspacing="0">
                <tr>
                    <td width="3%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Nro</strong></td>
                    <td width="22%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Asignatura</strong></td>
                    <td width="5%" class="fila_titulo" rowspan="2" align="center" valign="middle"><strong>Curso</strong></td>
                    <td colspan="4" class="fila_titulo" align="center" valign="middle"><strong>Nro de Estudiantes </strong></td>
                </tr>
                <tr>
                    <td width="3%" class="fila_titulo" align="center" valign="middle"><strong>Apr</strong></td>
                    <td width="5%" class="fila_titulo" align="center" valign="middle"><strong>Repr.</strong></td>
                    <td width="11%" class="fila_titulo" align="center" valign="middle"><strong>Aba</strong></td>
                    <td width="13%" class="fila_titulo" align="center" valign="middle"><strong>Total</strong></td>
                </tr>
                <?php $i = 1;
                while ($fconsulta = mssql_fetch_array($resultado)) {
                    echo "<tr>
                            <td align='center'>" . $i . "</td>
                            <td>" . $fconsulta["NombreMateria"] . "</td>
                            <td align='center'>" . $fconsulta["Curso"] . "</td>
                            <td align='center'>" . $fconsulta["Aprobados"] . "</td>
                            <td align='center'>" . $fconsulta["Reprobados"] . "</td>
                            <td align='center'>" . $fconsulta["Abandonos"] . "</td>
                            <td align='center'>" . $fconsulta["Total"] . "</td>
                          </tr>";
                    $i++;
                }
                ?>
            </table>
            <?php
        }
    ?><br /><br /><br /><br /><br />
    <?php include('pie.php');?>
</div>
