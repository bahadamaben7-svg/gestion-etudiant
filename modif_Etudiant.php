<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>  Mise à jour des infos de l'Etudiant </title>
	<link rel="stylesheet" type="text/css" href="modif_Etudiant.css">
</head>
<body>
	<!-- corps de la page -->

	<?php // connexion 

		include("connexion.php");
		if (empty($_POST['id']) AND empty($_POST['nom']) AND empty($_POST['prenom'])) {
			# info sur l'etudiant...

			$requete1 = " select * from etudiant where id = ? ";
			$resultat = $dbh->prepare($requete1);
			$resultat->execute(array($_GET["reference"]));
			$enreg = $resultat->fetchAll(PDO::FETCH_ASSOC);
			if (count($enreg)!=0) {
				foreach ($enreg as $rows) {
					# Remplissage des renseignement sur l'Etudiant en question ...
	?>			

			<div align="center">
				<h3>Modifier un Etudiant</h3>
				<hr width="50%" size="2"> 
				<form name="ModifierEtudiant" method="POST" action="modif_Etudiant.php">
					<table border="1">
						<tr>
		 					<td width="35%">N°.C.I.N:</td>
		 					<td width="65%"><input type="text" name="id" value="<?php echo($rows['id']); ?>" size="8" maxlength="9"></td>
		 				</tr>
						<tr>
							<td width="35%">Nom : </td>
							<td width="65%"><input type="text" name="nom" value="<?php echo($rows['nom']); ?>" size="25" maxlength="25" ></td>
						</tr>
						<tr>
							<td width="35%">Prenom : </td>
							<td width="65%"><input type="text" name="prenom" value="<?php echo($rows['prenom']); ?>" size="25" maxlength="25" ></td>
						</tr>
						<tr>
							<td width="35%">sexe : </td>
							<td width="65%">
								<select name="sexe">
									<?php if (strcmp($rows['sexe'], 'H')==0) { ?>
									<option value="H" selected>Homme</option>
									<?php }else{ ?>	 
										<option value="H">Homme</option><?php } ?>
									<?php if (strcmp($rows['sexe'], 'F')==0) { ?>
									<option value="F" selected>Femme</option>
									<?php }else{ ?>	 
										<option value="F">Femme</option><?php } ?>
								</select>
							</td>
						</tr>
					</table>
					<input type="hidden" name="id" value="<?php echo $rows['id']; ?>">
					<br>
					<input type="submit" value="Valider">&nbsp;&nbsp;
					<input type="reset" value="Annuler">
				</form>
				<a href="lstEtudiant.php">Liste des Etudiants</a>	
			</div>
		<?php 
		}} ?> 
		<?php }else{ //modification de l'étudiant
			$requete2 = " Update etudiant set id = :id, nom = :nom, prenom = :prenom, sexe = :sexe WHERE id = :id ";
			$resultat = $dbh->prepare($requete2);
			$resultat->execute(array(":nom"=>$_POST['nom'], ":prenom"=>$_POST['prenom'], ":sexe"=>$_POST['sexe'], ":id"=>$_POST['id']));
			?>
		<div align="center">
			<br> Merci, l'étudiant <b><?php echo($_POST['nom']." ".$_POST['prenom']); ?></b>
			<br>a bien été enrégistré
			<br><br><a href="AjouterEtudiant.php">Retour</a> 
		</div>
		<?php
 } 
?>
</body>
</html>