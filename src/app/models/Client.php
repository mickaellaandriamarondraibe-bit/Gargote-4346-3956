<?php

class Client
{
    public function __construct(private ?PDO $db = null)
    {
    }

    /** @return array<int, array{id_client: int, nom: string, e_mail: string|null, num_tel: string|null}> */
    public function lister(int $limite, int $decalage): array
    {
        if ($this->db === null) {
            return array_slice($this->donneesDemo(), $decalage, $limite);
        }

        $requete = $this->db->prepare(
            'SELECT id_client, nom, e_mail, num_tel
             FROM client
             ORDER BY nom COLLATE NOCASE ASC, id_client ASC
             LIMIT :limite OFFSET :decalage'
        );
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }

    public function compter(): int
    {
        if ($this->db === null) {
            return count($this->donneesDemo());
        }

        return (int) $this->db->query('SELECT COUNT(*) FROM client')->fetchColumn();
    }

    /** @return array{id_client: int, nom: string, e_mail: string|null, num_tel: string|null}|null */
    public function trouverParId(int $id): ?array
    {
        if ($this->db === null) {
            foreach ($this->donneesDemo() as $client) {
                if ($client['id_client'] === $id) {
                    return $client;
                }
            }

            return null;
        }

        $requete = $this->db->prepare(
            'SELECT id_client, nom, e_mail, num_tel
             FROM client
             WHERE id_client = :id_client'
        );
        $requete->bindValue(':id_client', $id, PDO::PARAM_INT);
        $requete->execute();
        $client = $requete->fetch();

        return $client === false ? null : $client;
    }

    /** @param array{nom: string, e_mail: string, num_tel: string} $donnees */
    public function creer(array $donnees): int
    {
        if ($this->db === null) {
            $clients = $this->donneesDemo();
            $nouvelId = $clients === []
                ? 1
                : max(array_column($clients, 'id_client')) + 1;
            $donnees['id_client'] = $nouvelId;
            $clients[] = $donnees;
            $this->enregistrerDonneesDemo($clients);

            return $nouvelId;
        }

        $requete = $this->db->prepare(
            'INSERT INTO client (nom, e_mail, num_tel)
             VALUES (:nom, :e_mail, :num_tel)'
        );
        $requete->execute($donnees);

        return (int) $this->db->lastInsertId();
    }

    /** @param array{nom: string, e_mail: string, num_tel: string} $donnees */
    public function modifier(int $id, array $donnees): bool
    {
        if ($this->db === null) {
            $clients = $this->donneesDemo();
            foreach ($clients as &$client) {
                if ($client['id_client'] === $id) {
                    $client['nom'] = $donnees['nom'];
                    $client['e_mail'] = $donnees['e_mail'];
                    $client['num_tel'] = $donnees['num_tel'];
                    unset($client);
                    $this->enregistrerDonneesDemo($clients);

                    return true;
                }
            }
            unset($client);

            return false;
        }

        $requete = $this->db->prepare(
            'UPDATE client
             SET nom = :nom, e_mail = :e_mail, num_tel = :num_tel
             WHERE id_client = :id_client'
        );
        $requete->execute([
            'nom' => $donnees['nom'],
            'e_mail' => $donnees['e_mail'],
            'num_tel' => $donnees['num_tel'],
            'id_client' => $id,
        ]);

        return $requete->rowCount() > 0 || $this->trouverParId($id) !== null;
    }

    public function supprimer(int $id): bool
    {
        if ($this->db === null) {
            $clients = $this->donneesDemo();
            $clientsFiltres = array_values(array_filter(
                $clients,
                static fn (array $client): bool => $client['id_client'] !== $id
            ));
            if (count($clientsFiltres) === count($clients)) {
                return false;
            }
            $this->enregistrerDonneesDemo($clientsFiltres);

            return true;
        }

        $requete = $this->db->prepare('DELETE FROM client WHERE id_client = :id_client');
        $requete->bindValue(':id_client', $id, PDO::PARAM_INT);
        $requete->execute();

        return $requete->rowCount() > 0;
    }

    /** @return array<int, array{id_client: int, nom: string, e_mail: string, num_tel: string}> */
    private function donneesDemo(): array
    {
        $this->demarrerSession();
        if (isset($_SESSION['clients_demo']) && is_array($_SESSION['clients_demo'])) {
            return $_SESSION['clients_demo'];
        }

        $clients = [
            ['id_client' => 1, 'nom' => 'Aina Rakoto', 'e_mail' => 'aina.rakoto@example.test', 'num_tel' => '+261 32 01 234 56'],
            ['id_client' => 2, 'nom' => 'Andry Rabe', 'e_mail' => 'andry.rabe@example.test', 'num_tel' => '+261 33 12 345 67'],
            ['id_client' => 3, 'nom' => 'Bako Randria', 'e_mail' => 'bako.randria@example.test', 'num_tel' => '+261 34 23 456 78'],
            ['id_client' => 4, 'nom' => 'Fara Rakotomalala', 'e_mail' => 'fara.rakoto@example.test', 'num_tel' => '+261 32 34 567 89'],
            ['id_client' => 5, 'nom' => 'Hery Andrianina', 'e_mail' => 'hery.andrianina@example.test', 'num_tel' => '+261 33 45 678 90'],
            ['id_client' => 6, 'nom' => 'Iary Rasoanaivo', 'e_mail' => 'iary.rasoanaivo@example.test', 'num_tel' => '+261 34 56 789 01'],
            ['id_client' => 7, 'nom' => 'Lalao Rakotobe', 'e_mail' => 'lalao.rakotobe@example.test', 'num_tel' => '+261 32 67 890 12'],
            ['id_client' => 8, 'nom' => 'Mamy Randrianarisoa', 'e_mail' => 'mamy.randria@example.test', 'num_tel' => '+261 33 78 901 23'],
            ['id_client' => 9, 'nom' => 'Miora Ravelomanana', 'e_mail' => 'miora.ravelo@example.test', 'num_tel' => '+261 34 89 012 34'],
            ['id_client' => 10, 'nom' => 'Nantenaina Rakotondrabe', 'e_mail' => 'nantenaina.r@example.test', 'num_tel' => '+261 32 90 123 45'],
            ['id_client' => 11, 'nom' => 'Njaka Andriamihaja', 'e_mail' => 'njaka.andria@example.test', 'num_tel' => '+261 33 01 234 56'],
            ['id_client' => 12, 'nom' => 'Ony Rasoanandrasana', 'e_mail' => 'ony.rasoa@example.test', 'num_tel' => '+261 34 12 345 67'],
            ['id_client' => 13, 'nom' => 'Tahina Rakotovao', 'e_mail' => 'tahina.rakotovao@example.test', 'num_tel' => '+261 32 23 456 78'],
            ['id_client' => 14, 'nom' => 'Tiana Rabe', 'e_mail' => 'tiana.rabe@example.test', 'num_tel' => '+261 33 34 567 89'],
            ['id_client' => 15, 'nom' => 'Toky Randriamampianina', 'e_mail' => 'toky.randria@example.test', 'num_tel' => '+261 34 45 678 90'],
            ['id_client' => 16, 'nom' => 'Voahirana Rakotomalala', 'e_mail' => 'voahirana.r@example.test', 'num_tel' => '+261 32 56 789 01'],
            ['id_client' => 17, 'nom' => 'Zo Andrianasolo', 'e_mail' => 'zo.andrianasolo@example.test', 'num_tel' => '+261 33 67 890 12'],
            ['id_client' => 18, 'nom' => 'Berthine Raveloson', 'e_mail' => 'berthine.r@example.test', 'num_tel' => '+261 34 78 901 23'],
            ['id_client' => 19, 'nom' => 'Dina Rakotondrazaka', 'e_mail' => 'dina.rakotondrazaka@example.test', 'num_tel' => '+261 32 89 012 34'],
            ['id_client' => 20, 'nom' => 'Eddy Randriamanantena', 'e_mail' => 'eddy.randria@example.test', 'num_tel' => '+261 33 90 123 45'],
            ['id_client' => 21, 'nom' => 'Fanja Rasoarimalala', 'e_mail' => 'fanja.rasoa@example.test', 'num_tel' => '+261 34 01 234 56'],
            ['id_client' => 22, 'nom' => 'Hasina Andriantsoa', 'e_mail' => 'hasina.andria@example.test', 'num_tel' => '+261 32 12 345 67'],
            ['id_client' => 23, 'nom' => 'Lova Rakotondrabe', 'e_mail' => 'lova.rakotondrabe@example.test', 'num_tel' => '+261 33 23 456 78'],
        ];

        usort($clients, static fn (array $a, array $b): int => strcasecmp($a['nom'], $b['nom']));
        $_SESSION['clients_demo'] = $clients;

        return $clients;
    }

    /** @param array<int, array<string, int|string>> $clients */
    private function enregistrerDonneesDemo(array $clients): void
    {
        $this->demarrerSession();
        $_SESSION['clients_demo'] = $clients;
    }

    private function demarrerSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
