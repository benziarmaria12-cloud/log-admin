<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body id="bodylogin">

    <header class="login_header">
        <div class="login_header-container">
            <img src="images/logo.png" alt="logo">
        </div>
    </header>

    <main class="main_login">

        <section class="login_hero">

            <div class="login_hero-container">

                <!-- LEFT SIDE -->

                <div class="login_info-container">

                    <p class="login_tag">
                        Division Production
                    </p>

                    <h1>
                        Gestion du <br>
                        Parc Informatique
                    </h1>

                    <div class="login_line"></div>

                    <p class="login_desc">
                        Plateforme de suivi des équipements,<br>
                        affectations, état et maintenance du <br>
                        parc informatique.
                    </p>

                </div>

                <!-- RIGHT SIDE -->

                <div class="login_card">

                    <div class="login_lock">
                        <i class="fa fa-lock"></i>
                    </div>

                    <h2>Bienvenue !</h2>

                    <p class="login_sub">
                        Connectez-vous à votre compte
                    </p>

                    <!-- FORM -->

                    <form action="login.php" method="POST">

                        <div class="login_input">

                            <i class="fa fa-user"></i>

                            <input
                                type="email"
                                name="email"
                                placeholder="Nom d’utilisateur ou email"
                                required>

                        </div>

                        <div class="login_input">

                            <i class="fa fa-lock"></i>

                            <input
                                type="password"
                                name="password"
                                id="pass"
                                placeholder="Mot de passe"
                                required>

                            <i class="fa fa-eye" onclick="toggle()"></i>

                        </div>

                        <div class="login_options">

                            <label>
                                <input type="checkbox">
                                Se souvenir de moi
                            </label>

                            <a href="#">
                                Mot de passe oublié ?
                            </a>

                        </div>

                        <button type="submit" class="login_btn">
                            Se connecter →
                        </button>

                    </form>

                    <!-- FOOTER -->

                    <div class="login_card-footer">

                        SONATRACH –
                        <span>Division Production</span>

                        <br>

                        © <span id="year"></span>
                        Tous droits réservés

                    </div>

                </div>

            </div>

        </section>

    </main>

    <script src="script.js"></script>

</body>

</html>
<!-- github -->