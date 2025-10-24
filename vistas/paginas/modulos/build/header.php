	<?php 
	if (isset($_GET["pagina"])) {
		$rutas = explode("/", $_GET["pagina"]);
		if ($rutas[0] == "member") {
				#miembros
			echo "\n"."<title>".ucwords($rutas[1])."</title>"."\n";
			$verificarRuta = "member";
		}elseif($rutas[0] == "admin") {
				#admin
			echo "\n"."<title>".ucwords($rutas[1])."</title>"."\n";
			$verificarRuta = "admin";
		}elseif($rutas[0] == "pages") {
			if (!isset($rutas[1])) {
				$rutas[1] = "404";
			}
				#paginas
			echo "\n"."<title>".ucwords($rutas[1])."</title>"."\n";
			echo '<meta property="og:title" content='.'"'.$rutas[1].'"'.' />'."\n";
			echo '<meta property="og:type" content="website" />'."\n";
			echo '<meta property="og:url" content='.'"'.$urlWeb.'/'.$rutas[0].'/'.$rutas[1].'"'.' />'."\n";
				//echo '<meta property="og:image" content="https://url.com/uploads/BVzBpBembi.png" />'."\n";
			echo '<meta property="og:site_name" content='.'"'.$nombreWeb.'"'.' />'."\n";
			echo '<link rel="canonical" href='.'"'.$urlWeb.'/'.$rutas[0].'/'.$rutas[1].'"'.' />'."\n";
			$verificarRuta = "pages";
		}elseif($rutas[0] == "auth"){
				#sesiones
			echo "\n"."<title>".ucwords($rutas[1])."</title>"."\n";
			echo '<meta property="og:title" content='.'"'.$rutas[1].'"'.' />'."\n";
			echo '<meta property="og:type" content="website" />'."\n";
			echo '<meta property="og:url" content='.'"'.$urlWeb.'/'.$rutas[0].'/'.$rutas[1].'"'.' />'."\n";
				//echo '<meta property="og:image" content="https://url.com/uploads/BVzBpBembi.png" />'."\n";
			echo '<meta property="og:site_name" content='.'"'.$nombreWeb.'"'.' />'."\n";
			echo '<link rel="canonical" href='.'"'.$urlWeb.'/'.$rutas[0].'/'.$rutas[1].'"'.' />'."\n";
			$verificarRuta = "auth";
		}elseif($rutas[0] == "profile") {
			echo "\n"."<title>".ucwords($rutas[1])."</title>"."\n";
			echo '<meta property="og:title" content='.'"'.$rutas[1].'"'.' />'."\n";
			echo '<meta property="og:type" content="website" />'."\n";
			echo '<meta property="og:url" content='.'"'.$urlWeb.'/'.$rutas[0].'/'.$rutas[1].'"'.' />'."\n";
				//echo '<meta property="og:image" content="https://url.com/uploads/BVzBpBembi.png" />'."\n";
			echo '<meta property="og:site_name" content='.'"'.$nombreWeb.'"'.' />'."\n";
			echo '<link rel="canonical" href='.'"'.$urlWeb.'/'.$rutas[0].'/'.$rutas[1].'"'.' />'."\n";
			$verificarRuta = "profile";
		}else{
				#enlaces y paginas sin "/"
			if ($rutas[0] == "contact" || $rutas[0] == "recent" || $rutas[0] == "earn") {

				$nombreWebMeta = $rutas[0];

			}else{

				$nombreWebMeta = $nombreWeb;

			}
			echo "\n"."<title>".ucwords($nombreWebMeta)."</title>"."\n";
			echo '<meta property="og:title" content='.'"'.$nombreWebMeta.'"'.' />'."\n";
			echo '<meta property="og:type" content="website" />'."\n";
			echo '<meta property="og:url" content='.'"'.$urlWeb.'/'.$rutas[0].'"'.' />'."\n";
				//echo '<meta property="og:image" content="https://url.com/uploads/BVzBpBembi.png" />'."\n";
			echo '<meta property="og:site_name" content='.'"'.$nombreWeb.'"'.' />'."\n";
			echo '<link rel="canonical" href='.'"'.$urlWeb.'/'.$rutas[0].'"'.' />'."\n";


			$verificarRuta = "link";
		}
	}else{
			#index
		echo "\n"."<title>".ucwords($nombreWeb)."</title>"."\n";
		echo '<meta property="og:title" content='.'"'.$nombreWeb.'"'.' />'."\n";
		echo '<meta property="og:type" content="website" />'."\n";
		echo '<meta property="og:url" content='.'"'.$urlWeb.'"'.' />'."\n";
				//echo '<meta property="og:image" content="https://url.com/uploads/BVzBpBembi.png" />'."\n";
		echo '<meta property="og:site_name" content='.'"'.$nombreWeb.'"'.' />'."\n";
		echo '<link rel="canonical" href='.'"'.$urlWeb.'"'.' />'."\n";
		$verificarRuta = "index";
	}
	?>