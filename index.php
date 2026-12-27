<?php
// Connexion à la base de données (AlwaysData)
require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Erreur connexion DB");
}

// Traitement du formulaire
if (isset($_POST['send'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $objet = htmlspecialchars($_POST['objet']);
    $message = htmlspecialchars($_POST['message']);

    $sql = "INSERT INTO portefoliomessage (name, email, objet, message)
            VALUES (:name, :email, :objet, :message)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':objet' => $objet,
        ':message' => $message
    ]);

    $success = "Message envoyé avec succès ✅";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio de Mathis FLAN - Développeur d'applications numériques">
    <title>Portfolio – Mathis FLAN</title>
    <link rel="icon"type="image/png" href="favicon.png">
    <link rel="stylesheet" href="style.css">
</head>

<body role="main">

    <header role="banner
        <div class="photo">
            <img src="images/Profil/profilMF.png" alt="Photo de profil">
        </div>

        <h1>Mathis FLAN</h1>
        <p>
            Étudiant en Bachelor Concepteur Développeur d’Applications Numériques<br>
            À la recherche d’un stage de 2 à 6 mois (février 2026)
        </p>
    </header>

    <nav role="navigation">
        <div class="nav-spacer"><a href="#about">À propos</a></div>
        <div class="nav-spacer"><a href="#skills">Compétences</a></div>
        <div class="nav-spacer"><a href="#projects">Projets académiques</a></div>
        <div class="nav-spacer"><a href="#parcours">Parcours & Expérience</a></div>
        <div class="nav-spacer"><a href="#contact">Contact</a></div>
        <div class="nav-spacer">
            <button id="darkModeToggle" class="nav-button">🌙 Mode sombre</button>
        </div>
    </nav>

    <div class="container">

        <section id="about">
            <h2>À propos de moi</h2>
            <p>
                Étudiant en deuxième année à l’IPI de Toulouse (groupe IGENSIA),
                je me spécialise dans la conception et le développement d’applications numériques.
                Passionné par la programmation et les projets techniques,
                je recherche un stage afin de mettre en pratique mes compétences.
            </p>
        </section>

        <section id="skills">
            <h2>Compétences</h2>

            <h3>Langages & Technologies</h3>
            <div class="skills-list">
                <div class="skill"><button>HTML / CSS / JavaScript</button></div>
                <div class="skill"><button>TypeScript</button></div>
                <div class="skill"><button>SQL / MySQL / PHP</button></div>
                <div class="skill"><button>Python</button></div>
                <div class="skill"><button>Java</button></div>
                <div class="skill"><button>C / C++</button></div>
            </div>

            <h3>Frameworks</h3>
            <div class="skills-list">
                <div class="skill"><button>Angular</button></div>
                <div class="skill"><button>React</button></div>
                <div class="skill"><button>NextJS</button></div>
            </div>
        </section>

        <section id="projects">
            <h2>Principaux projets académiques</h2>

            <div class="project">
                <h3>Projet Java – API & Interface Graphique</h3>
                <p>
                    Application Java permettant de récupérer des données depuis une API
                    et de les afficher via une interface graphique.
                </p>

                <p style="margin-top:10px;">
                    <a href="lib/java-project.php" style="
                        background:#1a1a1a;
                        color:white;
                        padding:8px 14px;
                        border-radius:5px;
                        text-decoration:none;
                        font-weight:bold;">
                        Voir le projet
                    </a>
                </p>
            </div>

            <div class="project">
                <h3>Projet MESI – Gestion de matériel informatique</h3>
                <p>
                    Prototype applicatif développé dans un cadre pédagogique
                    pour améliorer la gestion du matériel informatique d’un établissement.
                </p>
                <p style="margin-top:10px;">
                    <a href="lib/MESI-project.php" style="
                        background:#1a1a1a;
                        color:white;
                        padding:8px 14px;
                        border-radius:5px;
                        text-decoration:none;
                        font-weight:bold;">
                        Voir le projet
                    </a>
                </p>
            </div>

            <div class="project">
                <h3>Site Web PHP & MySQL</h3>
                <p>Gestion utilisateur, base de données et interface dynamique.</p>
            </div>

            <div class="project">
                <h3>Programmation d’un drone</h3>
                <p>Automatisation en Python (projet NSI).</p>
            </div>
        </section>

        <section id="parcours">
            <h2>Parcours & Expérience</h2>

            <div class="parcours-item">
                <h3>Stage chez Inetum – 2025</h3>
                <p>Développement et tests Java sur application SIRH.</p>
            </div>

            <div class="parcours-item">
                <h3>Second stage chez Inetum – 2026</h3>
                <p>Développement et tests d'un prototype de ChatBot pour l'entreprise.</p>
            </div>

            <div class="parcours-item">
                <h3>IPI – 2024 / 2026</h3>
                <p>Bachelor Concepteur Développeur d’Applications Numériques.</p>
            </div>
        </section>

        <section id="contact">
            <h2>Contact</h2>
            <p>Email : <a href="mailto:mathis.flan@edu.igensia.com">mathis.flan@edu.igensia.com</a></p>
            <p>Téléphone : <a href="tel:+33767247960">07 67 24 79 60</a></p>
            <p>LinkedIn : <a href="https://www.linkedin.com/in/mathis-flan/" target="_blank">Mathis FLAN</a></p>
            <p>GitHub : <a href="https://github.com/MathisFLAN" target="_blank">MathisFLAN</a></p>
        </section>

        <h3>Envoyer un message</h3>

        <form method="POST" action="#contact" class="contact-form">
            <input type="text" name="name" placeholder="Votre nom" required>
            <input type="email" name="email" placeholder="Votre email" required>
            <input type="text" name="objet" placeholder="Objet du message" required>
            <textarea name="message" placeholder="Votre message" required></textarea>
            <button type="submit" name="send">Envoyer</button>
            <?php if (!empty($success)) : ?>
                <p style="color:green;font-weight:bold;">
                    <?= $success ?>
                </p>
            <?php endif; ?>
        </form>

    </div>

    <footer>
        © 2025 - Portfolio de Mathis FLAN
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