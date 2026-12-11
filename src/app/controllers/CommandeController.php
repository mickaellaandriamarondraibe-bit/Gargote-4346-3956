<?php

class CommandeController
{
    public function nouvelle(): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire'])) {
            return;
        }

        $this->afficherFormulaire();
    }

    public function creer(): void
    {
        if (!Autorisation::roles(['utilisateur', 'gestionnaire'])) {
            return;
        }

        if (!Csrf::verifier($_POST['_csrf'] ?? null)) {
            Flight::response()->status(403);
            Flight::render('erreurs/403', ['message' => 'Le formulaire a expiré. Rechargez la page.']);
            return;
        }

        $commande = new Commande(Flight::db());
        $erreurs = [];

        $idClient = (int) ($_POST['id_client'] ?? 0);
        if (!in_array($idClient, array_column($commande->clients(), 'id_client'))) {
            $erreurs[] = 'Choisissez un client.';
        }

        // Lignes remplies, regroupées par produit : [id_produit => quantité]
        $idsProduits = array_column($commande->produits(), 'id_produit');
        $lignes = [];
        $produitsChoisis = array_values((array) ($_POST['produits'] ?? []));
        $quantites = array_values((array) ($_POST['quantites'] ?? []));
        foreach ($produitsChoisis as $i => $idProduit) {
            $idProduit = (int) $idProduit;
            $quantite = (int) ($quantites[$i] ?? 0);

            if ($idProduit === 0) {
                continue; // ligne laissée vide
            }
            if (!in_array($idProduit, $idsProduits) || $quantite < 1 || $quantite > 99) {
                $erreurs[] = 'Ligne ' . ($i + 1) . ' : choisissez un produit et une quantité entre 1 et 99.';
                continue;
            }
            $lignes[$idProduit] = ($lignes[$idProduit] ?? 0) + $quantite;
        }

        if ($lignes === [] && $erreurs === []) {
            $erreurs[] = 'Ajoutez au moins un produit.';
        }

        if ($erreurs !== []) {
            Flight::response()->status(422);
            $this->afficherFormulaire($erreurs);
            return;
        }

        $idCommande = $commande->creer($idClient, (int) $_SESSION['utilisateur']['id'], $lignes);
        $_SESSION['flash_commande'] = 'La commande n° ' . $idCommande . ' a été créée.';
        Flight::redirect('/commandes/nouvelle');
    }

    private function afficherFormulaire(array $erreurs = []): void
    {
        $commande = new Commande(Flight::db());
        $message = $_SESSION['flash_commande'] ?? null;
        unset($_SESSION['flash_commande']);

        Flight::render('commande/nouvelle', [
            'clients' => $commande->clients(),
            'produits' => $commande->produits(),
            'erreurs' => $erreurs,
            'message' => $message,
            'jetonCsrf' => Csrf::token(),
        ]);
    }
}
