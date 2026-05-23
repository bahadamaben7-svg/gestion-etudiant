<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Rechercher un Étudiant par Sexe</title>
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

    /* Style général des boutons du sous-menu de recherche */
    header a {
      color: #F7E444;
      text-decoration: none;
      border: 2px solid #45aaf2;
      background-color: rgba(69, 170, 242, 0.05);
      font-size: 16px;
      font-weight: bold;
      padding: 8px 16px;
      border-radius: 6px;
      display: inline-block;
      transition: all 0.3s ease;
    }

    header a:hover {
      background-color: #45aaf2;
      color: #303D58;
      transform: translateY(-2px);
    }

    /* Activation visuelle pour la page courante (NOM) */
    header .active a {
      background-color: #45aaf2;
      color: #303D58;
    }

    /* ==========================================================================
       2. BARRE DE NAVIGATION (SOUS-MENU DE RECHERCHE)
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
      margin: 5px 10px;
    }

    /* ==========================================================================
       3. CORPS DE LA PAGE & ZONE DE RECHERCHE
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
      max-width: 600px;
      margin: 0 auto 30px auto;
      text-align: center;
      background-color: rgba(0, 0, 0, 0.2);
      padding: 25px;
      border: 1px solid rgba(69, 170, 242, 0.3);
      border-radius: 8px;
    }

    .search-block label {
      display: block;
      margin-bottom: 12px;
      font-size: 16px;
      font-weight: bold;
      color: #e0e0e0;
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
      box-sizing: border-box;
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
      margin-left: 5px;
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

    th, td {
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

  <h1>RECHERCHER UN ÉTUDIANT PAR SEXE</h1>

  <header>
    <ul>
      <li><a href="index.php">ACCUEIL</a></li>
      <li><a href="RechercherEtudiant_Matricule.php">MATRICULE</a></li>
      <li class="active"><a href="RechercherEtudiant_Nom.php">NOM</a></li>
      <li><a href="RechercherEtudiant_prenoms.php">PRENOMS</a></li>
      <li><a href="RechercherEtudiant_sexe.php">SEXE</a></li>
    </ul>
  </header>

  <div id="corps">

    <div class="search-block">
      <form action="" method="post" id="search_form">
        <label for="s">Tapez ici votre Nom XXXX :</label>
        <input type="text" placeholder="Taper votre nom..." name="recherche_valeur" id="s" required value="<?php echo isset($_POST['recherche_valeur']) ? htmlspecialchars($_POST['recherche_valeur']) : ''; ?>" />
        <input type="submit" value="Rechercher" />
      </form>
    </div>

    <?php 
    // Connexion PDO
    define('USER1', 'root');
    define('PASS1', "");
    define('DSN1', 'mysql:host=localhost;dbname=ecole;charset=utf8');
    
    try {
        $dbh = new PDO(DSN1, USER1, PASS1);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        print "<div class='message-vide'>Erreur ! : ".$e->getMessage()."</div>";
        die();
    }
    
    // Requête SQL de base
    $sql = 'SELECT * FROM etudiant';
    $params = [];
    
    // Ajout du filtre si le formulaire est envoyé
    if (isset($_POST['recherche_valeur'])) {
        $sql .= ' WHERE nom LIKE :nom';
        $params[':nom'] = "%" . strtoupper(addcslashes($_POST['recherche_valeur'], '_')) . "%";
    }

    $resultats = $dbh->prepare($sql);
    $resultats->execute($params);
    ?>
     
    <table>
      <thead>
        <tr>
          <th>Matricule</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Sexe</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        if ($resultats->rowCount() > 0) {
            while ($d = $resultats->fetch(PDO::FETCH_ASSOC)) {
        ?>
              <tr>
                <td><?php echo htmlspecialchars($d['id']); ?></td>
                <td><?php echo htmlspecialchars($d['nom']); ?></td>
                <td><?php echo htmlspecialchars($d['prenom']); ?></td>
                <td><?php echo htmlspecialchars($d['sexe']); ?></td>
              </tr>
        <?php 
            }
            $resultats->closeCursor();
        } else {
            echo '<tr><td colspan="4" class="message-vide">Personne ne porte ce nom ou aucun résultat trouvé.</td></tr>';
            $dbh = null; 
        }
        ?>                                    
      </tbody>
    </table>

  </div>

  <div id="pied_de_page">
    © conçu par <strong>BAH ADAMA BEN</strong> — 2026
  </div>
</body>
</html>