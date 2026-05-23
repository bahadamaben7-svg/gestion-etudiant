<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>lstEtudiants</title>
  <style>
    /* ==========================================================================
       1. STYLES GÉNÉRAUX & PALETTE DE COULEURS (Issus de votre charte index.php)
       ========================================================================== */
    body {
      width: 95%;
      max-width: 1200px;
      margin: 0 auto;
      background-color: #303D58;
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #ffffff;
      padding: 20px 0;
    }

    h1 {
      text-align: center;
      color: #F7E444;
      margin-top: 10px;
      background-color: rgba(0, 0, 0, 0.4);
      padding: 20px;
      border: 2px solid #45aaf2;
      border-radius: 10px;
    }

    /* Style général des liens et boutons */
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

    /* ==========================================================================
       2. BARRE DE NAVIGATION (MENU HORIZONTAL)
       ========================================================================== */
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

    /* ==========================================================================
       3. CORPS DE LA PAGE & TABLEAUX
       ========================================================================== */
    #corps {
      margin: 20px auto;
      padding: 40px 20px;
      border: 2px solid rgba(247, 228, 68, 0.6);
      background-color: rgba(0, 0, 0, 0.4);
      max-width: 1122px;
      width: 100%;
      border-radius: 10px;
      box-sizing: border-box;
    }

    #corps h2 {
      text-align: center;
      color: #45aaf2;
      margin-top: 20px;
      margin-bottom: 15px;
    }

    table {
      width: 100%;
      max-width: 950px;
      margin: 15px auto 40px auto;
      border-collapse: collapse;
      background-color: rgba(0, 0, 0, 0.2);
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid rgba(69, 170, 242, 0.3);
    }

    th,
    td {
      padding: 12px 15px;
      text-align: left;
      /* Aligné à gauche pour une lecture propre */
    }

    th {
      background-color: rgba(69, 170, 242, 0.15);
      color: #F7E444;
      font-weight: bold;
      border-bottom: 2px solid #45aaf2;
    }

    tr {
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    tr:hover {
      background-color: rgba(255, 255, 255, 0.03);
    }

    /* Boutons Modifier / Supprimer dans le tableau */
    .actions-cell {
      white-space: nowrap;
    }

    .actions-cell a {
      color: #F7E444;
      text-decoration: none;
      border: 2px solid #45aaf2;
      background-color: rgba(69, 170, 242, 0.05);
      font-size: 14px;
      font-weight: bold;
      padding: 6px 12px;
      margin-right: 5px;
      border-radius: 4px;
      display: inline-block;
      transition: all 0.3s ease;
    }

    .actions-cell a:hover {
      background-color: #45aaf2;
      color: #303D58;
    }

    .actions-cell .btn-suppr {
      color: #ff6b6b;
      border-color: #ff4757;
      background-color: rgba(255, 71, 87, 0.05);
    }

    .actions-cell .btn-suppr:hover {
      background-color: #ff4757;
      color: #ffffff;
    }

    .message-vide {
      text-align: center;
      color: #e0e0e0;
      padding: 20px;
      border: 1px dashed rgba(247, 228, 68, 0.4);
      border-radius: 8px;
      margin: 15px auto;
      max-width: 950px;
    }

    .btn-retour {
      text-align: center;
      margin-top: 20px;
    }

    .btn-retour a {
      color: #F7E444;
      text-decoration: none;
      border: 2px solid #45aaf2;
      padding: 10px 20px;
      font-weight: bold;
      border-radius: 6px;
      display: inline-block;
    }

    .btn-retour a:hover {
      background-color: #45aaf2;
      color: #303D58;
    }

    /* ==========================================================================
       4. PIED DE PAGE
       ========================================================================== */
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

    /* ==========================================================================
       5. DESIGN ADAPTATIF (Mobile)
       ========================================================================== */
    @media screen and (max-width: 768px) {
      header li {
        display: block;
        margin: 10px 15px;
      }

      header a {
        display: block;
        font-size: 16px;
      }

      table,
      thead,
      tbody,
      th,
      td,
      tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 15px;
        border: 1px solid rgba(69, 170, 242, 0.3);
        border-radius: 6px;
        padding: 10px;
      }

      td {
        text-align: right;
        padding: 8px 5px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      }

      td::before {
        content: attr(data-label);
        float: left;
        font-weight: bold;
        color: #45aaf2;
      }

      .actions-cell {
        text-align: center;
      }

      .actions-cell a {
        width: 45%;
        box-sizing: border-box;
      }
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
    <h1>Liste des étudiants</h1>

    <?php
    // Connexion à la base de données
    include("connexion.php");
    ?>

    <h2>Sexe : Homme</h2>
    <?php
    $requete_H = "SELECT * FROM etudiant WHERE SEXE='H' ORDER BY NOM, PRENOM";
    $resultat_H = $dbh->query($requete_H);
    $enreg_H = $resultat_H->fetchAll(PDO::FETCH_ASSOC);

    if (count($enreg_H) != 0) {
    ?>
      <table>
        <thead>
          <tr>
            <th>N° C.I.N</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Sexe</th>
            <th>Modif/Suppr</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($enreg_H as $rows) { ?>
            <tr>
              <td data-label="N° C.I.N"><?php echo htmlspecialchars($rows['id']); ?></td>
              <td data-label="Nom"><?php echo htmlspecialchars($rows['nom']); ?></td>
              <td data-label="Prénom"><?php echo htmlspecialchars($rows['prenom']); ?></td>
              <td data-label="Sexe"><?php echo htmlspecialchars($rows['sexe']); ?></td>
              <td class="actions-cell">
                <a href="modif_Etudiant.php?reference=<?php echo urlencode($rows["id"]); ?>">Modifier</a>
                <a href="suppression.php?reference=<?php echo urlencode($rows["id"]); ?>" class="btn-suppr" onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">Supprimer</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } else { ?>
      <div class="message-vide">
        <b>Pour le moment, il n'y a aucun étudiant enregistré !!!</b>
      </div>
    <?php } ?>

    <h2>Sexe : Femme</h2>
    <?php
    $requete_F = "SELECT * FROM etudiant WHERE SEXE='F' ORDER BY NOM, PRENOM";
    $resultat_F = $dbh->query($requete_F);
    $enreg_F = $resultat_F->fetchAll(PDO::FETCH_ASSOC);

    if (count($enreg_F) != 0) {
    ?>
      <table>
        <thead>
          <tr>
            <th>N° C.I.N</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Sexe</th>
            <th>Modif/Suppr</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($enreg_F as $rows) { ?>
            <tr>
              <td data-label="N° C.I.N"><?php echo htmlspecialchars($rows['id']); ?></td>
              <td data-label="Nom"><?php echo htmlspecialchars($rows['nom']); ?></td>
              <td data-label="Prénom"><?php echo htmlspecialchars($rows['prenom']); ?></td>
              <td data-label="Sexe"><?php echo htmlspecialchars($rows['sexe']); ?></td>
              <td class="actions-cell">
                <a href="modif_Etudiant.php?reference=<?php echo urlencode($rows["id"]); ?>">Modifier</a>
                <a href="suppression.php?reference=<?php echo urlencode($rows["id"]); ?>" class="btn-suppr" onclick="return confirm('Voulez-vous vraiment supprimer cette étudiante ?');">Supprimer</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } else { ?>
      <div class="message-vide">
        <b>Pour le moment, il n'y a aucune étudiante enregistrée !!!</b>
      </div>
    <?php } ?>

    <div class="btn-retour">
      <a href="AjouterEtudiant.php">Retour</a>
    </div>

  </div>

 <div id="pied_de_page">
    © conçu par <strong>BAH ADAMA BEN</strong> — 2026
  </div>
</body>

</html>