<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<title>Ajouter un Étudiant</title>
	<style>
		/* Intégration de la Charte de l'index */
		body {
			width: 95%;
			max-width: 1200px;
			margin: 0 auto;
			background-color: #303D58;
			font-family: 'Segoe UI', Arial, sans-serif;
			color: #ffffff;
			padding: 20px 0;
		}

		header {
			margin-bottom: 25px;
			background-color: rgba(0, 0, 0, 0.4);
			padding: 15px 0;
			border-radius: 10px;
			border: 1px solid rgba(255, 255, 255, 0.1);
		}

		header ul {
			padding: 0;
			margin: 0;
			list-style-type: none;
			text-align: center;
		}

		header li {
			display: inline-block;
			margin: 5px 12px;
		}

		header a {
			color: #F7E444;
			text-decoration: none;
			border: 2px solid #45aaf2;
			background-color: rgba(69, 170, 242, 0.05);
			font-size: 18px;
			font-weight: bold;
			padding: 10px 20px;
			border-radius: 6px;
			display: inline-block;
			transition: all 0.3s ease;
		}

		header a:hover {
			background-color: #45aaf2;
			color: #303D58;
			transform: translateY(-2px);
		}

		/* Zone formulaire adaptée */
		#corps {
			margin: 20px auto;
			padding: 40px 20px;
			border: 2px solid rgba(247, 228, 68, 0.6);
			background-color: rgba(0, 0, 0, 0.4);
			max-width: 600px;
			width: 100%;
			border-radius: 10px;
			box-sizing: border-box;
		}

		h2 {
			text-align: center;
			color: #45aaf2;
			margin-top: 0;
		}

		.form-group {
			margin-bottom: 20px;
			text-align: left;
			display: flex;
			align-items: center;
			justify-content: space-between;
		}

		.form-group label {
			font-weight: bold;
			color: #ffffff;
			width: 30%;
		}

		.form-group input,
		.form-group select {
			width: 65%;
			padding: 10px;
			border: 2px solid #45aaf2;
			background-color: rgba(0, 0, 0, 0.3);
			color: #fff;
			border-radius: 6px;
			font-size: 16px;
			box-sizing: border-box;
		}

		.form-group input:focus,
		.form-group select:focus {
			outline: none;
			border-color: #F7E444;
		}

		/* Boutons d'action du formulaire */
		.btn-container {
			text-align: center;
			margin-top: 30px;
		}

		.btn {
			background-color: rgba(69, 170, 242, 0.1);
			color: #45aaf2;
			border: 2px solid #45aaf2;
			padding: 10px 25px;
			font-size: 16px;
			font-weight: bold;
			border-radius: 6px;
			cursor: pointer;
			margin: 0 10px;
			transition: all 0.3s;
		}

		.btn:hover {
			background-color: #45aaf2;
			color: #303D58;
		}

		.btn-annuler {
			color: #ff4757;
			border-color: #ff4757;
			background-color: rgba(255, 71, 87, 0.1);
		}

		.btn-annuler:hover {
			background-color: #ff4757;
			color: #fff;
		}

		#pied_de_page {
			margin-top: 30px;
			padding: 15px;
			background-color: rgba(0, 0, 0, 0.4);
			color: #F7E444;
			text-align: center;
			border: 1px solid rgba(247, 228, 68, 0.3);
			border-radius: 10px;
			font-size: 14px;
		}
	</style>
</head>

<body>

	<header>
		<ul>
			<li><a href="index.php">Accueil</a></li>
			<li><a href="AjouterEtudiant.php">Ajouter Étudiant</a></li>
			<li><a href="lstEtudiant.php">Liste Étudiants</a></li>
			<li><a href="RechercherEtudiant_Matricule.php">Recherche Étudiant</a></li>
		</ul>
	</header>

	<div id="corps">
		<h2>Saisie d'un nouveau étudiant</h2>
		<form action="enregistrer_etudiant.php" method="POST">
			<div class="form-group">
				<label>N° C.I.N :</label>
				<input type="text" name="cin" required>
			</div>
			<div class="form-group">
				<label>Nom :</label>
				<input type="text" name="nom" required>
			</div>
			<div class="form-group">
				<label>Prénom :</label>
				<input type="text" name="prenom" required>
			</div>
			<div class="form-group">
				<label>Sexe :</label>
				<select name="sexe">
					<option value="H">Homme</option>
					<option value="F">Femme</option>
				</select>
			</div>
			<div class="btn-container">
				<button type="submit" class="btn">Valider</button>
				<button type="reset" class="btn btn-annuler">Annuler</button>
			</div>
		</form>
	</div>

	<div id="pied_de_page">
		© conçu par <strong>BAH ADAMA BEN</strong> — 2026
	</div>
</body>

</html>