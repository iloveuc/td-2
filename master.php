<?php session_start(); ?>
<!DOCTYPE HTML>
<html>
<head>
<title>mastermind</title>
</head>
<body>
	<h1>mastermind</h1>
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

		if(isset($_SESSION['historique'])){
			?> 
			<h2>Histoire des multiplications</h2>
			<?php
			foreach($_SESSION['historique'] as $n => $r){
				echo "$n ! = $r <br/>\n";
			}
			echo "<hr/>\n";
		} else{
			$_SESSION['historique']=array();
		}

		if(isset($_GET['n']) && preg_match('/^[0..9]+$/',$_GET['n'])){
			 $a = array_map('intval', str_split($_GET['n']));
			 var_dump($a);
		}
		else{
			echo "Saisir un entier SVP!!!!";
		}

	?>
	<form action="" method="get">
		n <input type="number" name="n" size="4" pattern="%d{4}" title="entrez un code de quatre chiffres"><br>
		<input type="submit" value="vérifier" name="master">
	</form>
</body>
</html>