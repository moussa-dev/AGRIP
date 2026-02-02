<?php
session_start();
include_once "dbase.php";

if (isset($_SESSION['user_id'])) {
	header("Location:dash.php");
	exit;
}
?>





<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		body {
			background-color: #f5f5f5;
			color: #333;


		}

		header {
			background-color: #2c3e50;
			color: #fff;
			padding: 20px 0;
			text-align: center;

		}

		header h1 {
			margin-bottom: 10px;
			font-size: 2em;
		}

		header nav a {
			color: #ecf0f1;
			text-decoration: none;
			margin: 0 10px;
			font-weight: bold;

		}

		header nav a:hover {
			color: #f1c40f;
		}

		main {
			max-width: 900px;
			margin: 40px 0;
			padding: 0 20px;
		}

		main section {
			background-color: #fff;
			margin-bottom: 20px;
			padding: 20px;
			border-radius: 10px;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		}

		main h2 {
			margin-bottom: 10px;
			color: #2c3e50;
		}

		ul {
			list-style: disc inside;
			margin-left: 10px;
		}

		.btn {
			display: inline-block;
			padding: 10px 20px;
			margin: 5px 10px 0 0;
			background-color: #2c3e50;
			color: #fff;
			text-decoration: none;
			border-radius: 5px;

		}

		.btn:hover {
			background-color: #f1c40f;
			color: #333;
		}

		footer {
			text-align: center;
			padding: 15px 0;
			background-color: #2c3e50;
			color: #fff;
			margin-top: 40px;
			position: relative;
			bottom: 0;
			width: 100%;
		}

		@media(max-width:600px) {
			header h1 {
				font-size: 1.5em;
			}

			.btn {
				display: block;
				width: 100px;
				text-align: center;
				margin-bottom: 10px;
			}
		}
	</style>
</head>

<body>
	<header>
		<h1>Bienvenue sur tontine Manager</h1>
		<nav>
			<a href="login.php">Se connecter</a>
			<a href="register.php">S'inscrire</a>
		</nav>
	</header>
	<main>
		<section>
			<h2>A propos de notre application</h2>
			<p>Simplifier la gestion de vos tontines:creation,contributions,distributions,suivie des membres et
				transparence
				financiere,le tout en temps reel</p>
		</section>
		<section>
			<h2>Fontionnalites principales</h2>
			<ul>
				<li>Creer et gerer vos tontines facilement</li>
				<li>suivre les contributions en temps reel</li>
				<li>rappels automatique pour les paiements</li>
				<li>Acceder à l'historique des transactions</li>
			</ul>
		</section>
		<section>
			<h2>Commencez dès maintenant</h2>
			<a href="register.php" class="btn">Creer un compte</a>
			<a href="login.php" class="btn">Se connecter</a>
		</section>
	</main>
	<footer>
		<p>&copy;<?php echo date("Y"); ?>Tontine Manager. Tous droits reservés.</p>
	</footer>

</body>

</html>