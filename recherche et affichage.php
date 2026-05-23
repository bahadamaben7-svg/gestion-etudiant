<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Recherche et Affichage des Étudiants</title>
  <style>
    /* ==========================================================================
       1. STYLES GÉNÉRAUX & PALETTE DE COULEURS (Charte de votre index)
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

    /* Style général des boutons et liens */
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
       3. CORPS ET FORMULAIRE DE RECHERCHE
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

    .search-block {
      max-width: 500px;
      margin: 0 auto 30px auto;
      text-align: center;
      background-color: rgba(0, 0, 0, 0.2);
      padding: 20px;
      border: 1px solid rgba(69, 170, 242, 0.3);
      border-radius: 8px;
    }

    .search-block input[type="text"] {
      width: 60%;
      padding: 10px;
      border: 2px solid #45aaf2;
      background-color: rgba(0, 0, 0, 0.3);
      color: #fff;
      border-radius: 6px;
      font-size: 16px;
      outline: none;
    }

    .search-block input[type="text"]:focus {
      border-color: #F7E444;
    }

    .search-block input[type="submit"] {
      padding: 10px 20px;
      background-color: rgba(69, 170, 242, 0.1);
      color: #45aaf2;
      border: 2px solid #45aaf2;
      font-weight: bold;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .search-block input[type="submit"]:hover {
      background-color: #45aaf2;
      color: #303D58;
    }

    /* ==========================================================================
       4. STYLE DU TABLEAU DE RÉSULTATS
       ========================================================================== */
    table {
      width: 100%;
      max-width: 950px;
      margin: 20px auto;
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

    .message-vide {
      text-align: center;
      color: #ff6b6b;
      font-weight: bold;
      padding: 15px;
    }

    /* ==========================================================================
       5. PIED DE PAGE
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
    <h1>LISTE DE TOUS LES ÉTUDeIANTS</h1>

    <div class="search-block">
      <form action="" method="post" id="search_form">
        <input type="text" name="recherche_valeur" placeholder="Entrez un matricule..." value="<?php echo isset($_POST['recherche_valeur']) ? htmlspecialchars($_POST['recherche_valeur']) : ''; ?>" />
        <input type="submit" value="Rechercher" />
      </form>
    </div>

    <?php
    // Connexion PDO sécurisée
    define('USER1', 'root');
    define('PASS1', "");
    define('DSN1', 'mysql:host=localhost;dbname=ecole;charset=utf8');

    try {
      $dbh = new PDO(DSN1, USER1, PASS1);
      $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
      print "<div class='message-vide'>Erreur de connexion : " . $e->getMessage() . "</div>";
      die();
    }

    // Construction de la requête SQL
    $sql = 'SELECT * FROM etudiant';
    $params = [];

    if (!empty($_POST['recherche_valeur'])) {
      $sql .= ' WHERE id LIKE :id';
      $params[':id'] = "%" . $_POST['recherche_valeur'] . "%";
    }

    $resultats = $dbh->prepare($sql);
    $resultats->execute($params);
    ?>

    <table>
      <thead>
        <tr>
          <th>Matricule</th>
          <th>Nom</th>
          <th>Prénoms</th>
          <th>Sexe</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($resultats->rowCount() > 0) {
          // Utilisation correcte de la variable de boucle $id
          while ($id = $resultats->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <tr>
              <td><?php echo htmlspecialchars($id['id']); ?></td>
              <td><?php echo htmlspecialchars($id['nom']); ?></td>
              <td><?php echo htmlspecialchars($id['prenom']); ?></td>
              <td><?php echo htmlspecialchars($id['sexe']); ?></td>
            </tr>
        <?php
          }
          $resultats->closeCursor();
        } else {
          echo '<tr><td colspan="4" class="message-vide">Personne ne porte cette information ou tableau vide.</td></tr>';
        }
        $dbh = null; // Fermeture de la connexion
        ?>
      </tbody>
    </table>
  </div>

 <div id="pied_de_page">
    © conçu par <strong>BAH ADAMA BEN</strong> — 2026
  </div>

</body>

</html>