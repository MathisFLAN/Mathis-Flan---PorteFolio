<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Projet MESI – Gestion de matériel informatique dans un établissement scolaire">
    <title>Projet MESI – Gestion de matériel informatique</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="style.css">
</head>

<body role="main">

    <header role="banner">
        <h1>Projet MESI – Gestion de matériel informatique</h1>
        <p>
            Développement d’un prototype applicatif pour la gestion du matériel informatique d’un établissement
        </p>
    </header>

    <nav role="navigation">
        <div class="nav-spacer">
            <a href="../index.php">← Retour au portfolio</a>
        </div>
        <div class="nav-spacer">
            <a href="https://github.com/MathisFLAN/Mathis-FLAN_MESI-project" target="_blank">
                Voir le repository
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
                Le projet <strong>MESI</strong> a été réalisé dans un cadre pédagogique.
                Il consiste en la conception et le développement d’un prototype applicatif
                permettant de mieux gérer le matériel informatique d’un établissement scolaire.
            </p>
            <p>
                Ce projet a été développé suite à une demande formulée par des élèves de classes supérieures,
                souhaitant disposer d’un outil plus efficace pour suivre, organiser et gérer les équipements informatiques.
            </p>
        </section>

        <section>
            <h2>Contexte pédagogique</h2>
            <p>
                L’objectif principal du projet était de travailler dans des conditions proches du réel,
                en répondant à un besoin concret exprimé par des utilisateurs.
            </p>
            <p>
                Nous devions imaginer, concevoir et développer notre propre solution,
                sous la forme d’un prototype fonctionnel,
                en tenant compte des contraintes techniques et organisationnelles.
            </p>
        </section>

        <section>
            <h2>Objectifs du projet</h2>
            <ul>
                <li>Analyser un besoin utilisateur réel</li>
                <li>Concevoir une solution logicielle adaptée</li>
                <li>Développer un prototype fonctionnel</li>
                <li>Gérer des données liées au matériel informatique</li>
                <li>Structurer un projet de manière claire et maintenable</li>
            </ul>
        </section>

        <section>
            <h2>Fonctionnement général</h2>
            <p>
                Le prototype permet de centraliser les informations liées au matériel informatique
                (postes, équipements, état, disponibilité, etc.).
            </p>
            <p>
                Le projet a évolué au fil du développement afin d’améliorer l’ergonomie,
                la structure du code et la logique de gestion,
                comme détaillé dans le fichier <strong>MODIFICATION.md</strong>.
            </p>
        </section>

        <section>
            <h2>Gestion des utilisateurs</h2>
            <p>
                Le projet intègre également une <strong>page administrateur</strong>
                permettant de gérer les utilisateurs de l’application.
            </p>
            <p>
                Cette interface d’administration permet notamment d’ajouter,
                modifier ou supprimer des comptes utilisateurs,
                et de contrôler les accès aux fonctionnalités de gestion du matériel.
            </p>

            <img src="../images/MESI/admin.png" alt="Interface administrateur du projet MESI">
        </section>

        <section>
            <h2>Interface et utilisation</h2>
            <p>
                Une interface utilisateur a été mise en place afin de faciliter
                l’accès et la gestion des informations liées au matériel.
            </p>

            <img src="../images/MESI/interface.png" alt="Interface utilisateur du projet MESI">

            <p>
                L’application a été pensée pour être simple d’utilisation,
                tout en répondant efficacement aux besoins exprimés par les utilisateurs.
            </p>

        </section>

        <section>
            <h2>Technologies utilisées</h2>
            <ul>
                <li>PHP</li>
                <li>HTML / CSS</li>
                <li>Gestion de données</li>
                <li>Git / GitHub</li>
            </ul>
        </section>

        <section>
            <h2>Évolutions et améliorations</h2>
            <p>
                Le projet a connu plusieurs évolutions durant son développement.
                Ces modifications avaient pour but d’améliorer le fonctionnement global,
                la lisibilité du code et l’expérience utilisateur.
            </p>
            <p>
                Les différentes étapes et ajustements sont détaillés dans le fichier
                <strong>MODIFICATION.md</strong> du repository.
            </p>
        </section>

        <section>
            <h2>Liens utiles</h2>
            <p>
                Repository GitHub :
                <a href="https://github.com/MathisFLAN/Mathis-FLAN_MESI-project" target="_blank">
                    Mathis-FLAN_MESI-project
                </a>
            </p>
        </section>

    </div>

    <footer>
        © 2025 - Projet MESI de Mathis FLAN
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