# Maquettes des écrans principaux

Maquettes fil de fer de l'application Gargote, aux couleurs de la charte graphique :
rouge gourmand `#C7111E`, rouge profond `#AA0F17`, crème `#F5CC94` et jaune doré `#F5B52E`.
Chaque maquette comporte des pastilles numérotées, expliquées dans la légende en bas de l'image.

| # | Écran                                                  | Route                                                   | États montrés                                        |
| - | ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------ |
| 1 | [Accueil](01-accueil.svg)                                | `GET /`                                               | Visiteur, carrousel des spécialités                  |
| 2 | [Connexion](02-connexion.svg)                            | `GET /connexion`                                      | Erreur d'identifiants                                  |
| 3 | [Liste des clients](03-clients-liste.svg)                | `GET /clients`                                        | Message de succès, pagination, droits du gestionnaire |
| 4 | [Liste des clients vide](04-clients-liste-vide.svg)      | `GET /clients`                                        | Liste vide                                             |
| 5 | [Formulaire client](05-client-formulaire.svg)            | `GET /clients/nouveau`, `GET /clients/@id/modifier` | Erreurs de validation                                  |
| 6 | [Fiche client](06-client-fiche.svg)                      | `GET /clients/@id`                                    | Détail                                                |
| 7 | [Confirmation de suppression](07-client-suppression.svg) | `GET /clients/@id/supprimer`                          | Action destructive à confirmer                        |
| 8 | [Pages d&#39;erreur](08-erreurs.svg)                     | URL inconnue, droit insuffisant                         | 404 et 403                                             |
| 9 | [Liste en version mobile](09-mobile-clients.svg)         | `GET /clients`                                        | Affichage sur environ 390 px                           |

## Aperçu

![Accueil](01-accueil.svg)
![Connexion](02-connexion.svg)
![Liste des clients](03-clients-liste.svg)
![Liste des clients vide](04-clients-liste-vide.svg)
![Formulaire client](05-client-formulaire.svg)
![Fiche client](06-client-fiche.svg)
![Confirmation de suppression](07-client-suppression.svg)
![Pages d'erreur](08-erreurs.svg)
