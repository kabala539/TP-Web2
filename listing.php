<?php

include ("base.php");

$result= $connection ->query("SELECT * FROM etudiant");
?>

<!Doctype html>
<html>
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listing des Etudiants</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            font-family: Verdana, sans-serif;
            background-color: white;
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


        h1 {
            text-align : center;
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        th {
            background-color:   #1e40af;
            color: white;
            padding: 10px;
            text-transform: uppercase;
        }
        td{
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        tr:nth-child(even){
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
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






    <h1 class="title">Liste des Etudiants inscrits</h1>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Postnom</th>
        <th>Prenom</th>
        <th>Sexe</th>
        <th>Date de Naissance</th>
        <th>Adresse</th>
        <th>Numero de telephone</th>

    </tr>
    <?php
        while ($row = $result ->fetchArray(SQLITE3_ASSOC) ){
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['nom_etudiant']."</td>";
            echo "<td>".$row['postnom_etudiant']."</td>";
            echo "<td>".$row['prenom_etudiant']."</td>";
            echo "<td>".$row['sexe_etudiant']."</td>";
            echo "<td>".$row['DateNaissance']."</td>";
            echo "<td>".$row['adresse_etudiant']."</td>";
            echo "<td>".$row['telephone_etudiant']."</td>";
            echo "</tr>";
        }


    ?>

</table>

    <footer>
            <div class="logo">
                <p>URKIM<span>.</span></p>
            </div>
            <p class="right-footer">
                  Merci de visiter notre site web,
             nous espérons que vous trouverez toutes les informations dont vous avez besoin. <br>
              all rights reserved <span>&copy;2026</span>
            </p>
    </footer>


    
</body>
</html>

