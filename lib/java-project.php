<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Projet Java – Manipulation de données via une API et création d’une interface graphique en Java">
    <title>Projet Java – API & Interface Graphique</title>
    <link rel="icon"type="image/png" href="favicon.png">
    <link rel="stylesheet" href="style.css">
</head>

<body role="main">

    <header role="banner">
        <h1>Projet Java – API & Interface Graphique</h1>
        <p>
            Manipulation de données via une API et création d’une interface graphique en Java
        </p>
    </header>

    <nav role="navigation">
        <div class="nav-spacer">
            <a href="../index.php">← Retour au portfolio</a>
        </div>
        <div class="nav-spacer">
            <a href="https://github.com/MathisFLAN/Mathis_flan-Java-repository" target="_blank">
                Voir le repository GitHub
            </a>
        </div>
        <div class="nav-spacer">
            <button id="darkModeToggle" class="nav-button">🌙 Mode sombre</button>
        </div>
    </nav>

    <div class="container">

        <section>
            <h2>Présentation du projet</h2>
            <p>
                Ce projet Java a été réalisé dans un cadre pédagogique.
                Il a pour objectif de manipuler des données provenant d’une API, de les traiter en Java
                et de les afficher à l’aide d’une interface graphique.
            </p>
            <p>
                Le développement a été effectué avec <strong>IntelliJ IDEA</strong> et repose sur
                les principes de la programmation orientée objet.
            </p>
        </section>

        <section>
            <h2>Objectifs pédagogiques</h2>
            <ul>
                <li>Comprendre le fonctionnement des API</li>
                <li>Récupérer et traiter des données externes en Java</li>
                <li>Structurer un projet Java avec Gradle</li>
                <li>Créer une interface graphique interactive</li>
                <li>Appliquer les bases de la programmation orientée objet</li>
            </ul>
        </section>

        <section>
            <h2>Fonctionnement général</h2>
            <p>
                L’application repose sur plusieurs classes Java, chacune ayant un rôle précis.
                Les données sont récupérées depuis une API, transformées en objets Java,
                puis affichées et manipulées via une interface graphique.
            </p>
            <p>
                Le fichier <strong>Main.java</strong> est le point d’entrée du programme et permet de lancer l’application.
            </p>
            <div class="screenshot">
                <img src="../images/Java/structure.png" alt="Structure du projet Java dans IntelliJ IDEA">
            </div>
        </section>

        <section>
            <h2>Interface graphique</h2>
            <p>
                Une interface graphique a été développée à l’aide de <strong>GuiGinie</strong>.
                Elle permet à l’utilisateur d’interagir avec les données récupérées depuis l’API
                de manière visuelle et intuitive.
            </p>

            <!-- Capture d’écran de l’interface graphique ici -->
            <div class="screenshot">
                <img src="../images/Java/gui.png" alt="Interface graphique Java avec GuiGinie">
            </div>

        </section>

        <section>
            <h2>Technologies utilisées</h2>
            <ul>
                <li>Java</li>
                <li>API REST</li>
                <li>GuiGinie</li>
                <li>Gradle</li>
                <li>IntelliJ IDEA</li>
                <li>Git / GitHub</li>
            </ul>
        </section>

        <section>
            <h2>Lancer le projet</h2>
            <p>
                Le projet doit être ouvert dans <strong>IntelliJ IDEA</strong>.
            </p>
            <p>
                Pour lancer l’application :
            </p>
            <ul>
                <li>Ouvrir le fichier <strong>Main.java</strong></li>
                <li>Exécuter le fichier via IntelliJ</li>
            </ul>
        </section>

        <section>
            <h2>Liens utiles</h2>
            <p>
                Repository GitHub :
                <a href="https://github.com/MathisFLAN/Mathis_flan-Java-repository" target="_blank">
                    Mathis_flan-Java-repository
                </a>
            </p>
        </section>

    </div>

    <footer>
        © 2025 - Projet Java de Mathis FLAN
    </footer>

    <script>
        const toggleBtn = document.getElementById('darkModeToggle');

        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            toggleBtn.textContent = '☀️ Mode clair';
        }

        toggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            toggleBtn.textContent = document.body.classList.contains('dark-mode') ?
                '☀️ Mode clair' :
                '🌙 Mode sombre';
            localStorage.setItem(
                'darkMode',
                document.body.classList.contains('dark-mode') ? 'enabled' : 'disabled'
            );
        });
    </script>

</body>

</html>