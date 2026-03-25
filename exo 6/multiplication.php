<html>
	<head>
		<title>Multiplication</title>
	</head>

	<body>
		<h1>Multiplication</h1>
		<?php
			if (isset($_GET['x']) && isset($_GET['y'])){
				echo "Résultat {$_GET['x']} * {$_GET['y']} = ", $_GET['x'] * $_GET['y'], " !";
			}
		?>
	</body>
</html>