<?php



?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil URKIM</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        
        body {
             background-color : white;   
             font-family: verdana, sans-serif;
        }

/* En-tete et navigation */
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

        .btn-header {
            width: 30%;
            display: flex;
            justify-content: end;
        }



        .home-section{
            display:flex;
             justify-content: center;
            width: 100%;
        }

        .home-section .left{
            position: relative;
            height: 500px;
            width: 600px;
        }

        .home-section .left img{
            position: absolute;
            object-fit: cover;
            border: 8px solid white;
            box-shadow:  5px 5px 30px rgb(0, 0, 0,  0.1);
            border-radius: 2rem;
        }

        .home-section .image1 {
            width: 630px;
            height: 500px;
            transition: 0.5s;
        }

        .home-section .image2:hover {
            transform: scale(1.1) rotate(-10deg);
        }


        .home-section .left-image-2 {
            width: 350px;
            height: 350px;
            top: 150px;
            left: 250px;
            transition: 0.5s;
        }

        .right {
            margin-left: 100px;
            width: 30%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

        }

        .right h1{
            margin-top:-300px;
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

    <section class="home-section">
        <div class="left">
            <img class="image1" src="sg.jpeg" alt="">
        </div>

        <div class="right">
                  <h1>Bienvenue à URKIM</h1>
        <p>Soyez le bienvenue à l'université Révérend Kim, <br>
        nous vous présentons notre application web <br>
        qui vous permettra de vous inscrire à cette université. 
        En vous inscrivant, vous aurez accès à une multitude de ressources éducatives,  <br>
        des événements passionnants et d'une communauté dynamique d'étudiants et de professeurs. <br>
        Rejoignez-nous dès aujourd'hui et faites partie de notre famille universitaire ! <br>

        <br>
        
        <br>

        </p>

        </div>
    </div>

    </section>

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