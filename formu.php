<?php
include ("base.php");

if ($_SERVER ['REQUEST_METHOD'] == 'POST' ) {

    $nom = $_POST ['nom_etudiant'];
    $postnom = $_POST ['postnom_etudiant'];
    $prenom = $_POST ['prenom_etudiant'];
    $sexe = $_POST ['sexe_etudiant'];
    $datenaiss = $_POST ['DateNaissance'];
    $adresse = $_POST ['adresse_etudiant'];
    $tel = $_POST ['telephone_etudiant'];


    $inscrire = $connection -> prepare ("INSERT INTO  etudiant (nom_etudiant, postnom_etudiant,
                                                                prenom_etudiant, sexe_etudiant,
                                                                DateNaissance, adresse_etudiant,
                                                                telephone_etudiant) VALUES (:nom_etudiant, :postnom_etudiant,        
                                                                                            :prenom_etudiant, :sexe_etudiant,
                                                                                            :DateNaissance, :adresse_etudiant,
                                                                                            :telephone_etudiant)");
    
    
    $inscrire -> bindValue (':nom_etudiant', $nom, SQLITE3_TEXT);
    $inscrire -> bindValue (':postnom_etudiant', $postnom, SQLITE3_TEXT);
    $inscrire -> bindValue (':prenom_etudiant', $prenom, SQLITE3_TEXT);
    $inscrire -> bindValue (':sexe_etudiant', $sexe, SQLITE3_TEXT);
    $inscrire -> bindValue (':DateNaissance', $datenaiss, SQLITE3_TEXT);
    $inscrire -> bindValue (':adresse_etudiant', $adresse, SQLITE3_TEXT);
    $inscrire -> bindValue (':telephone_etudiant', $tel, SQLITE3_TEXT);
    $inscrire -> execute();

 
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription</title>
    <style>
        * { margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }

        body { font-family: Verdana, sans-serif; 
                background: white; 
        }

        header {
            padding: 1px 8%;
        }

        .logo{
            font-weight: bold; 
            font-size: 20px;        
        }

        .logo-div img {
            width: 30%;
            background-color: white;
            width: 165px;
            height: 150px;
        }

        .logo span{
            color: yellow;
        }


        section {
            padding: 10px 8%;
        }

        header {
            display: flex;
            justify-content : space-between;
            align-items: center;
            width: 100%;
        }

        .logo {
            font-weight: bold;
            font-size: 20px;
        }

        .logo-div {
            width: 30%;
        }

                ul {
            display:flex;
            justify-content: center;
            width: 40%;
            list-style : none;
        }

        ul li {
            padding : 10px 25px;
        }

        ul li a {
            text-decoration: none;
            color:  black;
            transition: 0.5s;
            font-size: 14px;
        }

        ul li a:hover, ul li a.active {
            background-color: blue;
            padding: 15px;
            color: #999;
            font-weight: bold;
            border-radius: 20px;
        }





        navbar { display: flex; 
                justify-content: space-between; 
                align-items: center; 
                flex-wrap: wrap; 
                gap: 10px; 
                margin-bottom: 22px; 
        }

        .brand { font-size: 1.6rem; 
                font-weight: 700; 
                color: #0c4a6e; 
        }

        nav ul { display: flex; 
                gap: 8px; 
                list-style: none; 
        }

        nav a { text-decoration: none; 
                color: #0c4a6e; 
                background: #dbeafe; 
                padding: 8px 14px; 
                border-radius: 8px; 
                transition: 0.2s ease; 
        }

        nav a:hover, nav .active { background: #0c4a6e; 
                                color: #fff; 
        }

        h1 { text-align: center; 
            margin: 12px 0 4px; 
            font-size: 2rem; 
            color: #1e40af; 
        }

        .subtitle { text-align: center; 
                    margin-bottom: 20px; 
                    color: black; 
        }

        .card { background: #fff; 
                border: 1px solid #cbd5e1; 
                border-radius: 14px; 
                padding: 20px; 
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08); 
        }

        .feedback { margin-bottom: 14px; 
        }

        .success { color: #065f46;
                   background: #dcfce7; 
                   padding: 10px 12px; 
                   border-radius: 8px; 
                   display: inline-block; 
        }

        .error { color: #b91c1c; 
                 background: #fee2e2; 
                 padding: 10px 12px; 
                 border-radius: 8px; 
                 display: inline-block; 
        }

        .form-grid { display: grid; 
                     gap: 14px; 
                     grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
                     margin-bottom: 14px; 
        }

        label { display: flex; 
                flex-direction: column; 
                font-size: 0.95rem; 
                color: #334155; 
        }

        input[type=text], input[type=date] { border: 1px solid #94a3b8; 
                                            border-radius: 8px; 
                                            padding: 9px 11px; 
                                            margin-top: 6px; 
        }

        .radio-group { display: flex;
                       gap: 8px; 
                       flex-wrap: wrap; 
                       margin-top: 6px; 
        }

        .actions { text-align: center; }

        .btn-primary { background: #1e3a8a; 
                        color: #fff; 
                        border: none; 
                        border-radius: 8px; 
                        padding: 11px 18px; 
                        font-size: 1rem; 
                        cursor: pointer; 
        }

        .btn-primary:hover { background: #1d4ed8; }

        .lien { text-align: center;
                 margin-top: 16px; 
        }

        .lien a { color: #1e3a8a; 
                font-weight: 600; 
                text-decoration: none; 
        }

        footer {
            background-color: white;
            border-radius: 60px 60px 0 0;
            padding: 20px 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            margin-top: 250px;
        }

        footer .right-footer {
            color: #999;
            font-size: 14px;

        }

        footer .right-footer span {
            color: blue;
        }
    </style>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <section class="urkim">
       <header>
             <div class="navbar">
                <div class="logo">
                        <div class="logo-div">
                            <img src="images.jpeg" alt="">
                         </div>
                </div>
                        
            </div>

        <ul>
            <li><a href="accueil.php">Accueil</a></li>
            <li><a href="formu.php">S'inscrire</a></li>
            <li><a href="listing.php">Listing</a></li>
        </ul>
    </div>
       </header>
  </section>




    <h1 class="title">FORMULAIRE D'INSCRIPTION</h1>
    <p class="subtitle">Veuillez remplir le formulaire afin de vous inscrire à l'université Révérend KIM</p>

    <div class="card">
      <form method="post" class="form-grid" novalidate>
        <label>Nom
          <input type="text" name="nom_etudiant" placeholder="Votre nom" required>
        </label>

        <label>Postnom
          <input type="text" name="postnom_etudiant" placeholder="Votre postnom">
        </label>

        <label>Prénom
          <input type="text" name="prenom_etudiant" placeholder="Votre prénom" required>
        </label>

        <label>Date de naissance
          <input type="date" name="DateNaissance" required>
        </label>

        <label>Adresse
          <input type="text" name="adresse_etudiant" placeholder="Votre adresse">
        </label>

        <label>Téléphone
          <input type="text" name="telephone_etudiant" placeholder="+243 99 123 4567" required>
        </label>

        <fieldset class="fieldset-custom">
          <legend>Sexe</legend>
          <div class="radio-group">
            <label><input type="radio" name="sexe_etudiant" value="Masculin"> Masculin</label>
            <label><input type="radio" name="sexe_etudiant" value="Féminin"> Féminin</label>
            <label><input type="radio" name="sexe_etudiant" value="Autre"> Autre</label>
          </div>
        </fieldset>

        <div class="actions">
          <button type="submit" class="btn-primary">S'inscrire</button>
        </div>

        <?php
        if ($_SERVER ['REQUEST_METHOD'] == 'POST' ) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Inscription réussie',
                        text: 'Vous êtes inscrit avec succès à l\'université Révérend KIM !',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
        ?>
      </form>
    </div>

    <div class="lien">
      <a href="listing.php">Voir les étudiants inscrits</a>
    </div>



   
    <footer>
            <div class="logo">
                <p>URKIM<span>.</span></p>
            </div>
            <p class="right-footer">
                  Merci de visiter notre site web,
             nous espérons que vous trouverez toutes les informations dont vous avez besoin.<br>
              all rights reserved <span>&copy;2026</span>
            </p>
    </footer>

</body>
</html>
    
