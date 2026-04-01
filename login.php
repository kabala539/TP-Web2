<?php
include ("base.php");

if ($_SERVER ['REQUEST_METHOD'] == 'POST'){
    $user = $_POST ['username'];
    $pass = $_POST ['motdepasse'];

    $soumettre = $connection -> prepare ("SELECT * FROM utilisateur WHERE username=:username AND motdepasse=:motdepasse");
    $soumettre -> bindValue (':username', $user, SQLITE3_TEXT);
    $soumettre -> bindValue (':motdepasse', $pass, SQLITE3_TEXT);
    $soumettre -> execute();
    $result = $soumettre -> execute();

}



?>

<!DOCTYPE html>
<html>    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification URKIM</title>
    <style>
        body {
            display: flex;
            justify-content: flex;
            align-items: center;
            height: 100vh;
            margin-top: -100px;
            font-family: Verdana, sans-serif;
        }
        h1{
            text-align: center;
        }
       form{
            background: #fff;
            padding:50px;
            margin-left: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            justify-content: center;
            align-items: center;

       }

    

       p {
            margin-top: 350px;
            margin-left: -410px;
            font-size: 16px;
            color: blue;
       }

        .title {
            margin-left: 200px;
            margin-top: -180px
        }

        .logo {
            margin-top: 70px;
            margin-left: -300px;
        }

        label {
            text-align: left;
            margin-left: -90px;
            font-size: 16px;
            color: blue;
        }

        input{
            border:1;
            padding: 5px;
            padding-right:30px;
            width: 150px;
            border-radius: 20px;
            overflow: hidden;
            align-items: right;
            height: fit-content;
            outline: none;
            color: blue;
       }

       .lien {
            margin-top: 350px;
            margin-left: -410px;
            font-size: 16px;
            color: blue;
       }

         .lien a {
                color: blue;
                text-decoration: none;
                font-weight: bold;
         }

        .lien a:hover {
                    text-decoration: underline;
        }
        .lien p{
        display: inline;
        margin-right: 5px;

        }        

    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <h1 class="title">Authentification URKIM</h1>

    <div class="logo" style="text-align: center;">
        <img src="images.jpeg" alt="">
    </div>

    <form method="post" style="text-align: center;">

            <label for="username">  Nom d'Utilisateur :
                <input type="text" name="username" placeholder="Entrez votre nom d'utilisateur" class="input1">
            </label> </BR> 

            <label for="motdepasse">Mot de passe :
                <input type="password" name="motdepasse" placeholder="Entrez votre mot de passe" class="input2">
            </label> <br>

            <input type="submit" value="Se connecter">

    <?php
        if ($_SERVER ['REQUEST_METHOD'] == 'POST'){
            if ($result -> fetchArray()){
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Connexion réussie !',
                        text: 'Bienvenue sur URKIM.',
                    }).then(() => {
                        window.location.href = 'accueil.php';
                    });
                </script>";
            } else {
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur de connexion',
                        text: 'Nom d\'utilisateur ou mot de passe incorrect.',
                    });
                </script>";
            }
        }


    ?>



    </form>

    <div class="lien">
        <p>Vous n'avez pas de compte ?</p> <a href="compte.php">Créer un compte</a>
    </div>

</body>
</html>