<?php

final class Client
{
    public function __construct(private PDO $db) {}

    /**
     * Liste les clients avec un tri côté serveur.
     *
     * @return array<int, array{id_client: int, nom: string, e_mail: string|null, num_tel: string}>
     */
    public function lister(
        int $limite,
        int $decalage,
        string $tri = 'nom',
        string $ordre = 'asc',
        array $filtres = []
    ): array {
        // Liste blanche : seules ces colonnes peuvent être utilisées pour le tri.
        $colonnesAutorisees = [
            'nom' => 'nom_complet',
            'email' => 'email',
            'telephone' => 'telephone',
        ];

        // Valeurs de secours si un paramètre inattendu est transmis.
        $colonne = $colonnesAutorisees[$tri] ?? $colonnesAutorisees['nom'];
        $sens = strtolower($ordre) === 'desc' ? 'DESC' : 'ASC';

        [$source, $params] = $this->source($filtres);
        $sql = '
        SELECT
            id_client,
            nom_complet AS nom,
            email AS e_mail,
            telephone AS num_tel
        ' . $source . ' ORDER BY ' . $colonne . ' COLLATE NOCASE ' . $sens . ',
                 id_client ASC
        LIMIT :limite OFFSET :decalage
    ';

        $requete = $this->db->prepare($sql);
        foreach ($params as $cle => $valeur) {
            $requete->bindValue($cle, $valeur);
        }
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }
    public function compter(array $filtres = []): int
    {
        [$source, $params] = $this->source($filtres);
        $requete = $this->db->prepare('SELECT COUNT(*) ' . $source);
        $requete->execute($params);

        return (int) $requete->fetchColumn();
    }

    // Les lignes et le compteur utilisent exactement les mêmes critères.
    private function source(array $filtres): array
    {
        $sql = 'FROM "Customer"
        WHERE supprime_le IS NULL';
        $params = [];
        if (isset($filtres['q'])) {
            $sql .= ' AND (instr(lower(nom_complet), lower(:q)) > 0 OR instr(lower(email), lower(:q)) > 0 OR instr(lower(telephone), lower(:q)) > 0)';
            $params[':q'] = $filtres['q'];
        }

        return [$sql, $params];
    }

    /** @return array{id_client: int, nom: string, e_mail: string|null, num_tel: string}|null */
    public function trouverParId(int $id): ?array
    {
        $requete = $this->db->prepare(
            'SELECT id_client, nom_complet AS nom, email AS e_mail, telephone AS num_tel
             FROM "Customer"
             WHERE id_client = :id_client AND supprime_le IS NULL'
        );
        $requete->bindValue(':id_client', $id, PDO::PARAM_INT);
        $requete->execute();
        $client = $requete->fetch();

        return $client === false ? null : $client;
    }

    /** @param array{nom: string, e_mail: string, num_tel: string} $donnees */
    public function creer(array $donnees): int
    {
        $requete = $this->db->prepare(
            'INSERT INTO "Customer" (nom_complet, email, telephone)
             VALUES (:nom, :e_mail, :num_tel)'
        );
        $requete->execute([
            'nom' => $donnees['nom'],
            'e_mail' => $donnees['e_mail'] === '' ? null : $donnees['e_mail'],
            'num_tel' => $donnees['num_tel'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** @param array{nom: string, e_mail: string, num_tel: string} $donnees */
    public function modifier(int $id, array $donnees): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "Customer"
             SET nom_complet = :nom, email = :e_mail, telephone = :num_tel
             WHERE id_client = :id_client AND supprime_le IS NULL'
        );
        $requete->execute([
            'nom' => $donnees['nom'],
            'e_mail' => $donnees['e_mail'] === '' ? null : $donnees['e_mail'],
            'num_tel' => $donnees['num_tel'],
            'id_client' => $id,
        ]);

        return $requete->rowCount() > 0 || $this->trouverParId($id) !== null;
    }

    public function coordonneesDejaUtilisees(string $telephone, string $email, ?int $idIgnore = null): array
    {
        $conditions = ['(telephone = :telephone OR (:email IS NOT NULL AND email = :email))'];
        $parametres = [
            'telephone' => $telephone,
            'email' => $email === '' ? null : $email,
        ];

        if ($idIgnore !== null) {
            $conditions[] = 'id_client != :id_client';
            $parametres['id_client'] = $idIgnore;
        }

        $requete = $this->db->prepare(
            'SELECT telephone, email
             FROM "Customer"
             WHERE ' . implode(' AND ', $conditions)
        );
        $requete->execute($parametres);
        $erreurs = [];
        foreach ($requete->fetchAll() as $existant) {
            if ($existant['telephone'] === $telephone) {
                $erreurs['num_tel'] = 'Ce numéro de téléphone est déjà utilisé.';
            }
            if ($email !== '' && strcasecmp((string) $existant['email'], $email) === 0) {
                $erreurs['e_mail'] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }

        return $erreurs;
    }

    public function supprimer(int $id): bool
    {
        $requete = $this->db->prepare(
            'UPDATE "Customer"
             SET supprime_le = CURRENT_TIMESTAMP
             WHERE id_client = :id_client AND supprime_le IS NULL'
        );
        $requete->bindValue(':id_client', $id, PDO::PARAM_INT);
        $requete->execute();

        return $requete->rowCount() > 0;
    }
}
