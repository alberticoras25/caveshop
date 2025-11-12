<?php
	function conectarWP()
	{
		$usuario = "itmoncla_us3r-c4v3sd";
		$pass = "C4v43dzZye9}NnvU)=23";
		$bd = "itmoncla_c4v3sh0p";
		$servidor = "localhost";
		$conexionWP = mysqli_connect($servidor, $usuario, $pass, $bd);
	
		if(mysqli_connect_errno())
		{
			echo "La conexión falló: " . mysqli_connect_error();
		}
		else
		{
			$_SESSION['conexionWP'] = $conexionWP;
		}	
	}

	function consulta_wp($sql)
	{
		conectarWP();
		$resultado = mysqli_query($_SESSION['conexionWP'],$sql);
		return $resultado;
	}
	
	function cuenta_registros_wp($resultado)
	{
		return mysqli_num_rows($resultado);	
	}
	
	function siguiente_registro_wp($resultado)
	{
		return mysqli_fetch_assoc($resultado);
		mysqli_close($_SESSION['conexionWP']);
	}

	function ultimo_multiconsulta_wp($sql)
	{
		mysqli_multi_query($_SESSION["conexionWP"], $sql);
		do {
			null;
		} while (mysqli_more_results($_SESSION['conexionWP']) && mysqli_next_result($_SESSION['conexionWP']));
		$result = mysqli_store_result($_SESSION['conexionWP']);
		return $result;
	}
	
	function ultimo_id_wp()
	{
		return mysqli_insert_id($_SESSION["conexionWP"]);
	}
	
	function inicia_transaccion_wp()
	{
		mysqli_autocommit($_SESSION['conexionWP'], FALSE);
	}
	
	function aplica_transaccion_wp()
	{
		mysqli_commit($_SESSION['conexionWP']);
		mysqli_autocommit($_SESSION['conexionWP'], TRUE);
	}
	
	function cancela_transaccion_wp()
	{
		mysqli_rollback($_SESSION['conexionWP']);
		mysqli_autocommit($_SESSION['conexionWP'], TRUE);
	}

	function liberar_bd_wp()
	{
		$conexionWP = $_SESSION['conexionWP'];
		while(mysqli_more_results($conexionWP))
		{
			if(mysqli_next_result($conexionWP))
			{
				$resultado = mysqli_use_result($conexionWP);
				mysqli_free_result($resultado);
			}
		}
	}

	function siguiente_registro_array_wp($resultado)
	{
		return convertArrayToUTF8(mysqli_fetch_array($resultado));
	}

	function convertArrayToUTF8WP($array)
	{
		array_walk_recursive($array, function ($item, $key) {
			if (!mb_detect_encoding($item, 'utf-8', true)) {
				$item = utf8_encode($item);
			}
		});

		return $array;
	}

	function deconvertArrayFromUTF8WP($array)
	{
		array_walk_recursive($array, function ($item, $key) {
			if (mb_detect_encoding($item, 'utf-8', true)) {
				$item = utf8_decode($item);
			}
		});

		return $array;
	}

	function deconvertStringFromUTF8WP($string)
	{
		if (mb_detect_encoding($string, 'utf-8', true)) {
			$string = utf8_decode($string);
		}

		return $string;
	}
