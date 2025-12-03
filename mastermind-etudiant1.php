<?php

// ===================================================================================
// 1. BLOC DE CONFIGURATION ET D'INITIALISATION
// ===================================================================================

// Définition des constantes pour la configuration du jeu
const LONGUEUR_CODE = 4;          // Nombre de pions dans la combinaison
const MAX_TENTATIVES = 12;        // Nombre maximum de tentatives autorisées

// Tableaux indexés des couleurs disponibles
// IMPORTANT: Les deux tableaux doivent avoir le même ordre pour que chaque indice corresponde
// Par exemple: l'indice 0 est 'R' et '🔴', l'indice 1 est 'V' et '🟢', etc.
$initialesCouleurs = ['R', 'V', 'B', 'J', 'P', 'N'];        // Les initiales que le joueur saisit
$emojisCouleurs = ['🔴', '🟢', '🔵', '🟡', '🟣', '⚫'];    // Les emojis correspondants

// Emojis pour les indices du résultat
const CLE_BIEN_PLACE = '🔑';      // Affiche quand un pion est bien placé
const PION_MAL_PLACE = '⚪';       // Affiche quand un pion est mal placé

// Affichage du message d'accueil du jeu
echo "
================================================================
           MASTERMIND EN CONSOLE PHP (BTS SIO 1)
================================================================
Objectif : Deviner la combinaison secrète de " . LONGUEUR_CODE . " pions en " . MAX_TENTATIVES . " tentatives maximum.
Couleurs disponibles : ";

// Affichage de toutes les couleurs disponibles avec leurs initiales
// On parcourt les deux tableaux avec l'index (foreach avec clé)
foreach ($initialesCouleurs as $index => $initiale) {
    echo $emojisCouleurs[$index] . " ($initiale) ";  // Affiche: 🔴 (R) 🟢 (V) etc.
}

echo "\n================================================================\n";


// ===================================================================================
// 2. GÉNÉRATION DE LA COMBINAISON SECRÈTE
// ===================================================================================

// Création d'un tableau vide pour stocker la combinaison secrète
$combinaisonSecrete = [];

// Génération aléatoire de 4 pions
for ($i = 0; $i < LONGUEUR_CODE; $i++) {
    // array_rand() retourne un index aléatoire du tableau $initialesCouleurs
    // Par exemple: 0, 3, 1, 5 pour choisir R, J, V, N
    $indexAleatoire = array_rand($initialesCouleurs);

    // On ajoute l'initiale correspondante à la combinaison secrète
    $combinaisonSecrete[] = $initialesCouleurs[$indexAleatoire];
}

// DÉBOGAGE (DÉCOMMENTEZ POUR VOIR LA COMBINAISON PENDANT LE DÉVELOPPEMENT)
// echo "DEBUG - Combinaison secrète : " . implode(" ", $combinaisonSecrete) . "\n";


// ===================================================================================
// 3. BOUCLE PRINCIPALE DU JEU
// ===================================================================================

$victoire = false;  // Variable pour suivre si le joueur a gagné

// Boucle qui répète le jeu jusqu'à 12 tentatives
// $tentative commence à 1 et va jusqu'à 12
for ($tentative = 1; $tentative <= MAX_TENTATIVES; $tentative++) {
    echo "\n--- Tentative $tentative / " . MAX_TENTATIVES . " ---\n";

    // ===============================================================================
    // 3.1. BLOC DE SAISIE ET VALIDATION
    // ===============================================================================

    // Initialisation du tableau proposition (vide au départ)
    $proposition = [];

    // Variable pour vérifier si la saisie est valide
    // On utilise une boucle while pour demander jusqu'à ce que ce soit correct
    $valide = false;

    // Boucle de validation : tant que la saisie n'est pas valide
    while (!$valide) {
        // Demande au joueur sa proposition (utilise readline() pour lire depuis le clavier)
        $saisie = readline("Entrez votre proposition (4 initiales, ex: RVBJ) : ");

        // Nettoyage de la saisie :
        // 1. strtoupper() = convertir en majuscules
        // 2. str_replace() = supprimer les espaces
        $saisie = strtoupper(str_replace(' ', '', $saisie));

        // VALIDATION 1 : Vérifier la longueur
        if (strlen($saisie) !== LONGUEUR_CODE) {
            echo "Erreur : La proposition doit contenir exactement " . LONGUEUR_CODE . " caractères.\n";
            continue;  // continue = recommencer la boucle while
        }

        // VALIDATION 2 : Vérifier que chaque caractère est une couleur valide
        // On convertit la chaîne en tableau de caractères avec str_split()
        $caracteres = str_split($saisie);

        // On parcourt chaque caractère
        $caracteresValides = true;
        foreach ($caracteres as $char) {
            // in_array() vérifie si le caractère existe dans $initialesCouleurs
            if (!in_array($char, $initialesCouleurs)) {
                echo "Erreur : Le caractère '$char' n'est pas une initiale de couleur valide.\n";
                $caracteresValides = false;
                break;  // break = sortir de la boucle foreach
            }
        }

        // Si un caractère invalide a été trouvé, on recommence
        if (!$caracteresValides) {
            continue;  // Retour au début de la boucle while
        }

        // Si on arrive ici, la saisie est valide !
        // On convertit la chaîne en tableau pour la traiter comme la combinaison secrète
        $proposition = str_split($saisie);
        $valide = true;  // Permet de quitter la boucle while
    }

    // ===============================================================================
    // 3.2. BLOC D'ANALYSE (ALGORITHME MASTERMIND)
    // ===============================================================================

    // Initialisation des compteurs
    $bienPlace = 0;   // Nombre de pions bien placés
    $malPlace = 0;    // Nombre de pions mal placés

    // On sauvegarde la proposition pour l'affichage (car on va la modifier)
    $propositionAffichage = $proposition;

    // On crée une copie de la combinaison secrète pour pouvoir la modifier
    // C'est important car on va marquer les pions utilisés avec null
    $secreteTravail = $combinaisonSecrete;

    // ÉTAPE 1 : CALCUL DES BIEN PLACÉS (🔑)
    // On compare les pions position par position
    for ($i = 0; $i < LONGUEUR_CODE; $i++) {
        // Si la proposition est identique à la secrète à cette position
        if ($proposition[$i] === $secreteTravail[$i]) {
            $bienPlace++;  // Compteur +1

            // IMPORTANT : On marque les pions utilisés avec null
            // Cela permet d'éviter de les compter deux fois
            $secreteTravail[$i] = null;
            $proposition[$i] = null;
        }
    }

    // ÉTAPE 2 : CALCUL DES MAL PLACÉS (⚪)
    // On cherche les pions qui existent dans la secrète mais mal placés
    foreach ($proposition as $couleurProp) {
        // On ne traite que les pions qui ne sont pas null
        // (les pions null ont déjà été comptés comme bien placés)
        if ($couleurProp !== null) {
            // array_search() cherche la première occurrence de $couleurProp dans $secreteTravail
            // Retourne l'index si trouvé, ou false si non trouvé
            $indexTrouve = array_search($couleurProp, $secreteTravail);

            if ($indexTrouve !== false) {
                $malPlace++;  // Compteur +1

                // IMPORTANT : On marque le pion de la secrète comme utilisé
                $secreteTravail[$indexTrouve] = null;
            }
        }
    }

    // ===============================================================================
    // 3.3. BLOC D'AFFICHAGE ET GESTION DE LA FIN DE PARTIE
    // ===============================================================================

    // AFFICHAGE 1 : Convertir la proposition en emojis pour l'afficher joliment
    $affichageProposition = "";  // Chaîne vide au départ

    foreach ($propositionAffichage as $initiale) {
        // Trouve l'index de l'initiale dans $initialesCouleurs
        $indexEmoji = array_search($initiale, $initialesCouleurs);

        // Récupère l'emoji correspondant
        $emoji = $emojisCouleurs[$indexEmoji];

        // Ajoute l'emoji à la chaîne (avec un espace après)
        $affichageProposition .= $emoji . " ";
    }

    // AFFICHAGE 2 : Afficher les indices (🔑 et ⚪)
    // str_repeat() répète une chaîne X fois
    // Par exemple: str_repeat('A', 3) = "AAA"
    $affichageIndices = str_repeat(CLE_BIEN_PLACE, $bienPlace) . str_repeat(PION_MAL_PLACE, $malPlace);

    // Affichage final de la tentative
    echo "Proposition : " . $affichageProposition . "\n";
    echo "Indices     : " . $affichageIndices . "\n";

    // VÉRIFICATION DE LA VICTOIRE
    if ($bienPlace === LONGUEUR_CODE) {
        // Si tous les pions sont bien placés, c'est gagné !
        $victoire = true;
        break;  // Sortir de la boucle for
    }

} // Fin de la boucle principale for


// ===================================================================================
// 4. BLOC DE RÉSULTAT FINAL
// ===================================================================================

// Conversion de la combinaison secrète en emojis
$affichageSecrete = "";  // Chaîne vide au départ

foreach ($combinaisonSecrete as $initiale) {
    // Même processus que pour l'affichage de la proposition
    $indexEmoji = array_search($initiale, $initialesCouleurs);
    $emoji = $emojisCouleurs[$indexEmoji];
    $affichageSecrete .= $emoji . " ";
}

// Affichage du résultat final
echo "\n================================================================\n";

if ($victoire) {
    // Affichage de la victoire avec le nombre de tentatives
    echo "🎉 FÉLICITATIONS ! Vous avez trouvé la combinaison secrète en $tentative tentatives !\n";
} else {
    // Affichage de la défaite
    echo "😭 DOMMAGE ! Vous avez atteint la limite de " . MAX_TENTATIVES . " tentatives.\n";
}

// Affichage de la combinaison secrète (révélée à la fin)
echo "La combinaison secrète était : " . $affichageSecrete . "\n";
echo "================================================================\n";
