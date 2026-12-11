<?php
declare(strict_types=1);

namespace App\Models;

final class User
{
    // al posto del database: un utente di prova (password "compiti2026")
    private const UTENTI = [
        ["id" => 1, "nome" => "Anna", "email" => "anna@example.com",
         "hash" => '$2y$10$.gj4RL/1wJD1LRE7pSM/Heennuxi1118.xAh.e6XEsKNc/htlS4IK'],
    ];

    /** @return array{id: int, nome: string, email: string}|null  l'utente senza l'hash, o null */
    public static function verifica(string $email, string $password): ?array
    {
        foreach (self::UTENTI as $u) {
            if ($u["email"] === $email && password_verify($password, $u["hash"])) {
                unset($u["hash"]);
                return $u;
            }
        }
        return null;
    }
}
