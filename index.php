<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <title>GESTION ÉTUDIANTS</title>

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

    /* Style des boutons du menu */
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
      border-color: #45aaf2;
      transform: translateY(-2px);
    }

    /* ==========================================================================
       3. CORPS DE LA PAGE
       ========================================================================== */
    #corps {
      margin: 20px auto;
      padding: 40px 20px;
      border: 2px solid rgba(247, 228, 68, 0.6);
      background-color: rgba(0, 0, 0, 0.4);
      text-align: center;
      color: #ffffff;
      max-width: 1122px;
      width: 100%;
      border-radius: 10px;
      box-sizing: border-box;
    }

    #corps h2 {
      text-align: center;
      color: #45aaf2;
      margin-top: 0;
    }

    #corps p {
      color: #e0e0e0;
      font-size: 16px;
      margin-bottom: 35px;
    }

    /* Conteneur pour aligner les blocs d'images proprement */
    .gallery-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: 20px;
    }

    .gallery-item {
      display: inline-block;
      background-color: rgba(0, 0, 0, 0.2);
      border: 2px solid #45aaf2;
      border-radius: 8px;
      padding: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease;
    }

    .gallery-item:hover {
      transform: scale(1.03);
      border-color: #F7E444;
    }

    #corps img {
      width: 310px;
      height: 200px;
      object-fit: cover;
      border-radius: 4px;
      display: block;
    }

    .image-caption {
      margin-top: 8px;
      font-size: 14px;
      font-weight: bold;
      color: #e0e0e0;
    }

    /* ==========================================================================
       4. PIED DE PAGE
       ========================================================================== */
    #pied_de_page {
      margin-top: 30px;
      margin-bottom: 20px;
      padding: 15px;
      background-color: rgba(0, 0, 0, 0.4);
      color: #F7E444;
      text-align: center;
      border: 1px solid rgba(247, 228, 68, 0.3);
      border-radius: 10px;
      font-size: 14px;
    }

    /* ==========================================================================
       5. DESIGN ADAPTATIF (Mobile / Tablettes)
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

      .gallery-container {
        flex-direction: column;
        align-items: center;
      }

      #corps img {
        width: 100% !important;
        max-width: 310px;
      }
    }
  </style>
</head>

<body>

  <h1>GESTION ÉTUDIANTS</h1>

  <header>
    <ul>
      <li><a href="index.php">Accueil</a></li>
      <li><a href="AjouterEtudiant.php">Ajouter Étudiant</a></li>
      <li><a href="lstEtudiant.php">Liste Étudiants</a></li>
      <li><a href="RechercherEtudiant_Matricule.php">Recherche Étudiant</a></li>
    </ul>
  </header>

  <div id="corps">
    <marquee behavior="alternate">
      <h2>Bienvenue sur notre page d'inscription !</h2>
    </marquee>
    <p>Cette plateforme est dédiée à la gestion des étudiants pour les travaux pratiques de M. Serge BOKPE.</p>

    <div class="gallery-container">

      <div class="gallery-item">
        <img src="vn.png" alt="Salle informatique et serveurs">
        <div class="image-caption">Infrastructures Réseaux</div>
      </div>

      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=350&q=80" alt="Étudiants qui codent">
        <div class="image-caption">Espace Développement</div>
      </div>

      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=350&q=80" alt="Code PHP et Base de données">
        <div class="image-caption">Base de données MySQL</div>
      </div>

    </div>
  </div>

  <div id="pied_de_page">
    © conçu par <strong>BAH ADAMA BEN</strong> — 2026
  </div>

</body>

</html>