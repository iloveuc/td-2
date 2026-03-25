<!DOCTYPE HTML>

<html>
<head>
<title>factoriel</title>
</head>
<body>
	<h1>factoriel</h1>
	<?php
		ini_set("display_errors", 1); error_reporting(E_ALL);

		function fact(int $n){
			if ($n <= 0){
				return 1;
			}
			else{
				return $n*fact($n-1);
			}
		}

		if(isset($_GET['n']) && preg_match('/^[0-9]+$/',$_GET['n'])){
			echo "Résultat: {$_GET['n']}!=".fact((int)$_GET['n'])."<br ./>";
		}
		else{
			echo "Saisir un entier SVP!!!!";
		}

	?>
	<form action="" method="get">
		n <input type="number" name="n" size="10"><br>
		<input type="submit" value="factoriel !" name="fact">
	</form>
</body>
</html>