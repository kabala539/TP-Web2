<?php
include ("base.php");

if ($_SERVER ['REQUEST_METHOD'] == 'POST')
{
    $user = $_POST ['username'];
    $pass = $_POST ['motdepasse'];

    $soumettre = $connection -> prepare ("INSERT INTO utilisateur (username, motdepasse) VALUES (:username, :motdepasse)");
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de compte</title>
    <style>
        body{
            display: flex;
            justify-content: flex;
            align-items: center;
            height: 100vh;
            margin-top: -100px;
            font-family: Verdana, sans-serif;
        }
        h1{
            text-align: center;
            margin-left: 200px;
            margin-top: -180px;
        }
        form{
            background: #fff;
            padding: 50px;
            margin-left: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            justify-content: center;
            align-items: center;
        }
        img{
            margin-top: 70px;
            margin-left: -300px;
        }

        label{
            text-align: left;
            margin-left: -90px;
            font-size; 16px;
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
    <h1>Création de compte</h1>
    <div class="image">
        <img src="images.jpeg" alt="Image de compte">
    </div>
    <form method="post">
        <label for="username">Nom d'Utilisateur :
            <input type="text" name="username" placeholder="Entrez votre nom d'utilisateur" required>
        </label> <br>
        <label for="motdepasse">Mot de passe :
            <input type="password" name="motdepasse" placeholder="Entrez votre mot de passe" required>
        </label> <br>
        <input type="submit" value="Créer un compte">

            <?php
           if ($_SERVER ['REQUEST_METHOD'] == 'POST'){
                echo "
                <script>
                    Swal.fire({
                        title: 'Succès!',
                        text: 'Votre compte a été créé avec succès.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                  });
                </script>
                ";
           }

            ?>




    </form>

            <div class="lien">
                <p>Revenir à l'authentification :</p> <a href="login.php">Se connecter</a>
            </div>


</body>
</html>