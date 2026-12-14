<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HobbyBuddy</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Icônes -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <!-- Header -->
    <header>

        <h2 class="logo">
            <i class="fa-solid fa-people-group"></i>
            Hobby<span>Buddy</span>
        </h2>

        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#activites">Activités</a>
            <a href="#temoignages">Témoignages</a>
        </nav>

        <div class="boutons-header">
            <a href="#">Se connecter</a>
            <a href="#">S'inscrire</a>
        </div>

    </header>


    <main>

        <!-- Première section -->
        <section id="accueil" class="hero">

            <div class="hero-text">

                <p class="hero-label">Communauté de loisirs</p>

                <h1>
                    Trouvez des personnes qui partagent
                    <span>vos passions</span>
                </h1>

                <p>
                    HobbyBuddy est une plateforme qui vous permet de trouver des personnes partageant
                     les mêmes passions,
                     de rencontrer de nouveaux partenaires et de pratiquer vos loisirs ensemble.
                </p>

            </div>

            <div class="hero-image">

                <img
                    src="img/Personal Interests and Hobbies That Will Improve Your Quality of Life.jpg"
                    alt="Des amis qui jouent de la guitare">

            </div>

        </section>


        <!-- Section des hobbies -->
        <section id="activites" class="activites">

            <h2>Explorez vos hobbies</h2>

            <div class="cartes">
                <?php foreach ($activet as $cart):?>

                <a href="sport.html"class="carte">

                    <img
                        src="<?=htmlspecialchars($cart['img'])?>" alt="Activité ">
                    <div class="carte-contenu">

                        <h3><?= htmlspecialchars($cart['titre'])?></h3>

                        <p>
                          <?= htmlspecialchars($cart['description'])?>
                        </p>

                    </div>

                </a>
                <?php endforeach;?>

            </div>

        </section>


        <!-- Comment ça marche -->
        <section class="comment-ca-marche">

            <h2>Comment ça marche ?</h2>

            <div class="etapes">
                <?php foreach ($etapes as $etape):?>

                <div class="etape">
                    <h3>  <?= htmlspecialchars($etape['titre'])?></h3>
                    <p> <?= htmlspecialchars($etape['description'])?></p>
                </div>

             <?php endforeach;?>
            </div>

        </section>


        <!-- Section inscription -->
        <section class="inscription">

            <div>
                <h2>Prêt à vivre de nouvelles passions ?</h2>

                <p>
                    Rejoignez <strong>HobbyBuddy</strong> et faites partie
                    d'une communauté passionnée !
                </p>
            </div>

            <a href="#">
                S'inscrire gratuitement
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </section>

    </main>


    <!-- Footer -->
    <footer id="contact">

        <h2 class="logo">
            Hobby<span>Buddy</span>.
        </h2>

        <p>© 2026 HobbyBuddy. Tous droits réservés.</p>

    </footer>

</body>
</html>