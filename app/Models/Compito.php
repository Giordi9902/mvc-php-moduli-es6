<?php
declare(strict_types=1);

namespace App\Models;

final class Compito
{
    private const COMPITI = [
        ["utente" => 1, "titolo" => "Esercizi sulle equazioni", "materia" => "matematica", "scadenza" => "2026-12-14", "fatto" => false],
        ["utente" => 1, "titolo" => "Tema su Leopardi", "materia" => "italiano", "scadenza" => "2026-12-15", "fatto" => false],
        ["utente" => 1, "titolo" => "Relazione di laboratorio", "materia" => "fisica", "scadenza" => "2026-12-10", "fatto" => true],
        ["utente" => 1, "titolo" => "Versione di latino", "materia" => "latino", "scadenza" => "2026-12-09", "fatto" => true],
        ["utente" => 1, "titolo" => "Ripasso della Rivoluzione francese", "materia" => "storia", "scadenza" => "2026-12-18", "fatto" => false],
    ];

    public static function riepilogo(int $utente): array
    {
        $miei = array_values(array_filter(self::COMPITI, fn ($c) => $c["utente"] === $utente));
        $daFare = array_values(array_filter($miei, fn ($c) => !$c["fatto"]));
        usort($daFare, fn ($a, $b) => strcmp($a["scadenza"], $b["scadenza"]));
        return [
            "totali" => count($miei),
            "fatti" => count($miei) - count($daFare),
            "daFare" => count($daFare),
            "prossimi" => array_map(fn ($c) => ["titolo" => $c["titolo"], "materia" => $c["materia"],
                "scadenza" => $c["scadenza"]], array_slice($daFare, 0, 3)),
        ];
    }
}
