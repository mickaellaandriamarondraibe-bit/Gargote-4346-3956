# Note de recherche — Gargote-4346-3956

Binôme : ANDRIAMARONDRAIBE Mickaella Sambatra (ETU004346) et ANDRIAMIARAMANANA Florencia Agnes Dalilah (ETU003956).

Une réponse courte par piste de recherche du cahier des charges (`01-Cahier_des_charges_application.pdf`, sections 4 et 6), avec la source consultée et ce que le projet en a fait. Les sources sont listées en fin de document.

---

## 1. Besoins fonctionnels

### Authentification

**Comment stocker un mot de passe en sécurité ?**
Jamais en clair : on enregistre seulement un hachage lent et salé (bcrypt ou argon2). À la connexion, on compare le mot de passe saisi au hachage, sans jamais pouvoir le relire. Un secret (clé de jeton, identifiants de messagerie) se place dans une variable d'environnement, hors du dépôt Git.
*Dans le projet :* `password_hash()` / `password_verify()` (bcrypt), aucun secret dans le dépôt. *Sources :* [S1] p. 1, [S9].

**Session ou jeton : quelle différence ?**
Avec une session, l'état reste sur le serveur et le navigateur ne garde qu'un identifiant dans un cookie. Un jeton (JWT) contient lui-même les informations signées et voyage avec chaque requête : pratique pour une API, mais difficile à révoquer avant son expiration. Pour une application rendue par le serveur, la session est plus simple à invalider.
*Dans le projet :* session PHP, identifiant régénéré à la connexion (`session_regenerate_id`), détruite à la déconnexion. *Source :* [S1] p. 1.

**Authentification et autorisation : quelle différence ?**
L'authentification vérifie qui est connecté. L'autorisation décide ensuite ce que cette personne a le droit de faire, selon son rôle et la propriété des données. Être connecté ne donne pas tous les droits.
*Dans le projet :* `Autorisation::roles()` au début de chaque action, et contrôle du propriétaire pour les commandes. *Source :* [S1] p. 1-2.

**Où vérifier les droits ?**
Toujours côté serveur, sur chaque route : masquer un bouton ne protège rien, et un rôle envoyé par le navigateur ne doit jamais être cru. Test simple : changer l'identifiant dans l'adresse (`/commandes/2` puis `/commandes/3`) et vérifier le refus.
*Dans le projet :* rôle relu dans la base à chaque page, champ « rôle » ignoré dans le profil, droits de chaque écran testés par `composer test:parcours`. *Source :* [S1] p. 2.

### Navigation

**Que désigne une route ?**
L'association entre une adresse (méthode + chemin, par exemple `GET /clients/@id`) et le code qui produit l'écran. Une adresse par écran rend la page partageable, compatible avec le bouton « retour », et stable au rafraîchissement.
*Dans le projet :* un fichier de routes par partie du site dans `app/routes/`. *Source :* [S1] p. 2.

**Comment traiter une adresse inexistante ?**
Répondre avec le code 404 et une page dédiée qui propose de revenir à l'accueil ou au menu. Jamais de page blanche ni d'erreur technique.
*Dans le projet :* `Flight::map('notFound')` et la vue `erreurs/404`. *Source :* [S1] p. 2.

### Liste

**Pagination côté client ou côté serveur ?**
Côté serveur dès que les données grossissent : avec 100 000 lignes, tout envoyer au navigateur rend la page lente et inutilisable. Le serveur ne renvoie qu'une page (`LIMIT` / `OFFSET`) et le nombre total d'éléments.
*Dans le projet :* pagination SQL, testée avec 10 000 produits (niveau 2). *Source :* [S1] p. 2.

**Comment trier et filtrer sans tout charger ?**
Le tri, la recherche et les filtres sont faits par la base, avant la pagination : sinon le tri ne porterait que sur la page affichée. Les critères restent dans l'adresse (paramètres GET), pour être conservés au retour. Une liste vide affiche un message clair.
*Dans le projet :* colonnes de tri choisies dans une liste autorisée, requêtes préparées, filtres gardés dans l'adresse. *Source :* [S1] p. 2.

### Détail

**En quoi consiste le problème N+1 ?**
Une requête charge N éléments, puis le code lance une requête de plus pour chacun (N requêtes de plus) : la page ralentit à mesure que les données augmentent. La solution est une jointure, ou une seule requête groupée pour toutes les données liées.
*Dans le projet :* détail de commande chargé avec des jointures (client, statut, lignes avec produit). *Source :* [S1] p. 3.

**Comment réagir à un identifiant inexistant ?**
Vérifier côté serveur que l'élément existe et renvoyer une réponse propre (404 avec un message clair), au lieu d'une erreur technique.
*Dans le projet :* `/clients/999` et `/commandes/999` répondent 404 (testé automatiquement). *Source :* [S1] p. 3.

### Formulaire

**Où valider les données ?**
Dans le navigateur pour le confort (champs typés, `required`), puis obligatoirement sur le serveur pour la sécurité, car le navigateur peut être contourné. En cas d'erreur : un message précis sous le champ, et la saisie conservée.
*Dans le projet :* attributs HTML et validation dans chaque contrôleur, code 422 avec la saisie réaffichée. *Source :* [S1] p. 3.

**Comment éviter le double envoi ?**
Désactiver le bouton dès le premier clic, rediriger après un POST réussi (motif POST / redirection / GET), et, pour aller plus loin, donner un jeton unique à chaque formulaire : si le même jeton revient, le serveur ne crée rien une seconde fois.
*Dans le projet :* `formulaires.js` désactive le bouton, et la classe `EnvoiUnique` empêche les doublons quand on réessaie après une coupure réseau. *Source :* [S1] p. 3.

### Suppression

**Suppression logique ou définitive ?**
La suppression logique (date `supprime_le`) retire l'élément des listes sans l'effacer : il reste restaurable depuis une corbeille, et l'action est notée dans le journal. La suppression définitive est irréversible : elle doit être réservée à un rôle, confirmée, et bloquée si des données en dépendent.
*Dans le projet :* archivage pour le gestionnaire, effacement définitif depuis la corbeille pour l'administrateur seulement. *Source :* [S1] p. 3.

**Que devient une donnée liée ?**
Il faut une règle métier par relation : bloquer la suppression, propager en cascade, ou mettre la référence à `NULL`. Une cascade mal pensée peut effacer des milliers de lignes ou laisser des données orphelines.
*Dans le projet :* un client ou un produit présent dans une commande ne peut pas être effacé, et restaurer un produit exige que sa catégorie soit active. *Source :* [S1] p. 3.

### Tableau de bord

**Quels indicateurs pour ce métier ?**
Trois au maximum, ceux que le gérant veut voir en premier, avec leur période : chiffre d'affaires, nombre de commandes et commandes en attente. Les totaux doivent être identiques à ceux des listes. Les calculs lourds s'appuient sur des index, un cache ou un calcul planifié.
*Dans le projet :* cartes calculées sur les mêmes lignes que le tableau, index sur la date des commandes, alertes de stock bas et de retard. *Source :* [S1] p. 4.

**Quel graphique pour quelle donnée ?**
Une courbe ou des barres dans le temps pour une évolution (chiffre d'affaires par jour), des barres pour comparer des catégories, rarement un camembert. Le graphique indique sa période et son unité, et ne remplace pas les valeurs essentielles écrites en texte.
*Dans le projet :* barres du chiffre d'affaires par jour (au moins 7 jours), en ariary. *Source :* [S1] p. 4.

### Profil et paramètres

**Quelles modifications demandent une vérification supplémentaire ?**
Changer le mot de passe exige l'ancien. Changer l'adresse e-mail exige de confirmer la nouvelle par un lien, en gardant l'ancienne jusque-là. Le rôle ne se modifie jamais depuis le profil.
*Dans le projet :* ancien mot de passe exigé, lien de confirmation pour la nouvelle adresse, champ « rôle » ignoré. *Source :* [S1] p. 4.

### Retour utilisateur

**Quels états prévoir pour chaque écran ?**
Quatre : chargement, succès, erreur et vide. Les messages restent visibles assez longtemps, et la couleur est toujours accompagnée d'un texte ou d'une icône.
*Dans le projet :* message de succès après redirection, erreurs sous les champs, message « aucun résultat », bouton désactivé pendant l'envoi, bandeau hors ligne. *Source :* [S1] p. 4.

**Comment présenter une erreur sans détail technique ?**
Afficher un message simple qui dit quoi faire, et garder le détail technique dans le journal du serveur. Pour les sujets sensibles, le message reste neutre : « mot de passe oublié » répond pareil que l'adresse existe ou non.
*Dans le projet :* page 500 générique, détail dans `error_log`, message neutre pour la réinitialisation. *Sources :* [S1] p. 1 et 4, [S9].

---

## 2. Design d'interface

**Que désigne un persona ?**
Un personnage fictif mais réaliste, construit à partir d'observations, qui représente un groupe d'utilisateurs : son rôle, ses objectifs, ses contraintes et son contexte d'usage. Il sert à décider pour quelqu'un de précis plutôt que pour « tout le monde ».
*Pour ce projet, par exemple :* « Soa, gestionnaire de la gargote, saisit les commandes pendant le service, vite et parfois sur téléphone ». Ce persona justifie des formulaires courts et des boutons larges. Nous ne l'avons pas construit à partir d'entretiens réels. *Source :* [S2].

**Que désigne un parcours utilisateur ?**
La suite des étapes qu'une personne suit pour atteindre un but, avec ses actions, ses pensées et ses points de friction à chaque étape. On le dessine pour repérer où l'utilisateur hésite ou abandonne.
*Dans le projet :* parcours « prendre une commande » : connexion → Commandes → Nouvelle commande → choix du client et des produits → validation → détail avec historique. *Sources :* [S1] p. 1 (parcours type), [S3].

**Comment organiser un menu ?**
Peu d'entrées (5 à 7), nommées avec les mots de l'utilisateur, rangées par fréquence d'usage, toujours au même endroit, avec l'entrée active mise en évidence. Le menu s'adapte au rôle : on ne montre pas ce qui est interdit.
*Dans le projet :* Accueil, Clients, Commandes, Tableau de bord, Produits, Administration et Mon profil, selon le rôle, avec un soulignement rouge pour la page active. *Source :* [S4].

**Que montre un tri par cartes ?**
On donne aux participants des cartes portant les contenus du site et on leur demande de les regrouper et de nommer les groupes. Le résultat montre comment les utilisateurs rangent l'information dans leur tête, et donc quelles rubriques et quels libellés choisir pour le menu.
*Dans le projet :* pas réalisé. Le menu a été construit à partir des entités du cahier des charges (clients, commandes, produits). Un tri par cartes avec deux ou trois personnes de la gargote permettrait de vérifier ces libellés. *Source :* [S5].

**Que contient une charte graphique ?**
Les règles visuelles qui rendent le produit reconnaissable et cohérent : logo et ses usages, couleurs (principale, accent, texte, fonds) avec leurs codes, typographie, styles des composants, et ton des messages.
*Dans le projet :* `docs/charte-graphique.md` (logo, 7 couleurs, une famille de police, 3 niveaux de boutons, ton des messages). *Source :* charte du projet.

**Grille, échelle d'espacement, hiérarchie typographique : quelles pratiques courantes ?**
Une grille de colonnes avec une largeur maximale de contenu et des marges fixes. Des espacements multiples d'une même unité (4 ou 8 px) pour un rythme régulier. Une échelle de tailles de texte limitée (titre, sous-titre, texte, légende), qui marque la hiérarchie par la taille et la graisse plutôt que par la couleur.
*Dans le projet :* contenu centré sur 1120 px au maximum, une seule famille de police, titres en gras. Les espacements (surtout 8, 10, 16, 20 et 24 px) et les tailles de texte (de 0,84 à 1 rem) ne suivent pas encore une échelle stricte : c'est un point à simplifier. *Source :* [S6].

**Quel contraste minimal recommandé ?**
WCAG 2.2, niveau AA : 4,5:1 entre le texte et son fond, 3:1 pour le grand texte (24 px, ou 18,66 px en gras) et pour les éléments d'interface (bordures de champs, icônes utiles).
*Dans le projet :* mesuré au niveau 2 : texte principal 15,5:1, texte secondaire 6,8:1, texte blanc sur bouton rouge 6,0:1. *Source :* [S7].

**Quelle taille pour une zone tactile ?**
WCAG 2.2 demande au moins 24 × 24 px (critère 2.5.8, niveau AA) et recommande 44 × 44 px (critère 2.5.5, niveau AAA). Apple conseille 44 × 44 points et Material Design 48 × 48 dp, avec un espace entre deux zones voisines.
*Dans le projet :* boutons et champs de 44 à 48 px de haut, liens du menu espacés. *Sources :* [S7], [S8].

**Que désigne un design system ?**
Un ensemble partagé de règles et de composants réutilisables (couleurs, typographie, boutons, champs, messages), documenté, pour construire toutes les pages de la même façon. Il évite de redessiner chaque écran et garde l'interface cohérente quand plusieurs personnes y travaillent.
*Dans le projet :* une version réduite : la charte, et des classes CSS communes (`panel`, `primary-link`, `form-field`, `flash-message`) dans `app.css`. *Source :* [S10].

**Quels états faut-il dessiner pour un composant ?**
Pour un bouton ou un champ : normal, survol, focus clavier (contour visible), appuyé, désactivé, et, selon le cas, chargement, erreur et succès. Pour une liste : chargement, vide, erreur et remplie.
*Dans le projet :* focus jaune visible, bouton désactivé pendant l'envoi, champ en erreur avec `aria-invalid` et message, liste vide dessinée dans la maquette 4. *Sources :* [S6], [S1] p. 4.

**Quels outils de maquette existent ?**
Le papier et le crayon pour les premiers croquis. Des outils de maquette fil de fer (Balsamiq). Des outils de conception et de prototypage cliquable : Figma, ou Penpot (libre et gratuit). Il est aussi possible de dessiner directement en SVG ou en HTML / CSS.
*Dans le projet :* maquettes fil de fer en SVG, rangées dans `docs/maquettes/`. *Source :* [S11].

**Comment mener un test avec peu d'utilisateurs ?**
Environ cinq personnes suffisent à révéler la plupart des problèmes d'utilisabilité, selon Nielsen. Il vaut mieux plusieurs petits tests après chaque correction qu'un seul grand. On donne une tâche concrète (« prenez une commande de deux plats pour Jean Rakoto »), on observe sans aider, et on note où la personne hésite.
*Dans le projet :* pas encore fait avec une personne extérieure : c'est une faiblesse connue, notée dans le `README`. *Source :* [S12].

---

## 3. Compléments du niveau 3

**Pourquoi un jeton de réinitialisation doit-il expirer et ne servir qu'une fois ?**
Un lien reçu par e-mail peut être lu par quelqu'un d'autre (boîte partagée, transfert, historique). L'expiration courte et l'usage unique limitent la fenêtre pendant laquelle il peut servir. Le jeton est stocké haché, pour qu'une fuite de la base ne donne pas de lien utilisable.
*Dans le projet :* 5 minutes, usage unique, SHA-256, 3 demandes par heure. *Sources :* [S1] p. 1, [S9].

**Pourquoi un nouvel essai peut-il créer un doublon ?**
La requête peut arriver au serveur et être enregistrée, mais la réponse se perdre : le navigateur croit à un échec et l'utilisateur renvoie. Un jeton unique par formulaire permet au serveur de reconnaître le second envoi et de ne rien créer.
*Dans le projet :* classe `EnvoiUnique`, testée en envoyant deux fois le même formulaire. *Source :* [S1] p. 3.

**Où enregistrer les préférences ?**
Côté serveur, liées au compte, pour les retrouver sur tous les navigateurs : un cookie ou le stockage du navigateur les perdrait à la déconnexion ou sur un autre appareil. Les textes traduits se rangent dans un fichier par langue, avec les mêmes clés.
*Dans le projet :* table `UserPreference`, fichiers `app/lang/fr.php` et `en.php`. *Source :* [S1] p. 4 (piège « préférences perdues à la déconnexion »).

---

## Sources

| Réf. | Source |
| --- | --- |
| S1 | ITUniversity, *Les besoins fondamentaux d'une application*, version 2, décembre 2026 (`02-Besoins_fondamentaux_application_V2.pdf`), et *Cahier des charges* (`01-Cahier_des_charges_application.pdf`). |
| S2 | Nielsen Norman Group, *Personas Make Users Memorable* — https://www.nngroup.com/articles/persona/ |
| S3 | Nielsen Norman Group, *Journey Mapping 101* — https://www.nngroup.com/articles/journey-mapping-101/ |
| S4 | Nielsen Norman Group, *Menu-Design Checklist: 17 UX Guidelines* — https://www.nngroup.com/articles/menu-design/ |
| S5 | Nielsen Norman Group, *Card Sorting: Uncover Users' Mental Models* — https://www.nngroup.com/articles/card-sorting-definition/ |
| S6 | Google, *Material Design 3* : mise en page, typographie et états — https://m3.material.io/foundations |
| S7 | W3C, *Web Content Accessibility Guidelines (WCAG) 2.2*, critères 1.4.3, 1.4.11, 2.5.5 et 2.5.8 — https://www.w3.org/TR/WCAG22/ |
| S8 | Apple, *Human Interface Guidelines — Accessibility* — https://developer.apple.com/design/human-interface-guidelines/accessibility |
| S9 | OWASP, *Password Storage Cheat Sheet* et *Forgot Password Cheat Sheet* — https://cheatsheetseries.owasp.org/ |
| S10 | Nielsen Norman Group, *Design Systems 101* — https://www.nngroup.com/articles/design-systems-101/ |
| S11 | Sites des outils : https://www.figma.com, https://penpot.app, https://balsamiq.com |
| S12 | Jakob Nielsen, *Why You Only Need to Test with 5 Users*, 2000 — https://www.nngroup.com/articles/why-you-only-need-to-test-with-5-users/ |
