<<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Suppression d'un étudiant</title>
  <style>
    /* ==========================================================================
       1. STYLES GÉNÉRAUX & PALETTE DE COULEURS
       ========================================================================== */
    body {
      width: 95%;
      max-width: 1200px;
      margin: 0 auto;
      background-color: #303D58;
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #ffffff;
      padding: 40px 0;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 80vh;
    }

    /* ==========================================================================
       2. BLOC DE CONFIRMATION DE SUPPRESSION
       ========================================================================== */
    .confirmation-box {
      max-width: 550px;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      border: 2px solid #ff6b6b; /* Bordure rouge pour indiquer une action destructive (suppression) */
      padding: 40px 20px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      box-sizing: border-box;
    }

    .confirmation-box p {
      font-size: 18px;
      line-height: 1.6;
      margin-bottom: 25px;
    }

    .matricule-highlight {
      color: #F7E444; /* Ton jaune pour faire ressortir le matricule */
      font-size: 22px;
      display: inline-block;
      margin: 5px 0;
      background-color: rgba(247, 228, 68, 0.1);
      padding: 2px 10px;
      border-radius: 4px;
    }

    /* Style du bouton Retour */
    .btn-retour {
      color: #45aaf2;
      text-decoration: none;
      border: 2px solid #45aaf2;
      background-color: rgba(69, 170, 242, 0.05);
      font-size: 16px;
      font-weight: bold;
      padding: 10px 25px;
      border-radius: 6px;
      display: inline-block;
      transition: all 0.3s ease;
    }

    .btn-retour:hover {
      background-color: #45aaf2;
      color: #303D58;
      transform: translateY(-2px);
    }

    /* ==========================================================================
       3. PIED DE PAGE
       ========================================================================== */
    #pied_de_page {
      margin-top: 40px;
      color: rgba(255, 255, 255, 0.5);
      text-align: center;
      font-size: 14px;
    }
    
    #pied_de_page strong {
      color: #F7E444;
    }
  </style>
</head>
<body>

    <?php  
      // Inclusion de ta connexion existante
      include("connexion.php");
      
      // Exécution de la suppression sécurisée
      if (isset($_GET['reference'])) {
          $requete = "DELETE FROM etudiant WHERE id = ?";
          $resultat = $dbh->prepare($requete);
          $resultat->execute(array($_GET['reference']));
          $matricule = $_GET['reference'];
      } else {
          $matricule = "Inconnu";
      }
    ?>

    <div class="confirmation-box">
        <p>
          Merci, l'étudiant au n° C.I.N <br>
          <strong class="matricule-highlight"><?php echo htmlspecialchars($matricule); ?></strong> <br>
          a bien été supprimé avec succès.
        </p>
        
        <a href="lstEtudiant.php" class="btn-retour">Retour à la liste</a>
    </div>

    <div id="pied_de_page">
        © conçu par <strong>BAH ADAMA BEN</strong> — 2026
    </div>

</body>
</html>