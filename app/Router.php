<?php
declare(strict_types=1);

namespace App;

final class Router
{
    /** @var array<string, array<string, array{class-string, string}>> metodo -> percorso -> [classe, metodo] */
    private array $rotte = [];

    public function get(string $percorso, array $azione): void
    {
        $this->rotte["GET"][$percorso] = $azione;
    }

    public function post(string $percorso, array $azione): void
    {
        $this->rotte["POST"][$percorso] = $azione;
    }

    public function dispatch(string $metodo, string $percorso): void
    {
        $azione = $this->rotte[$metodo][$percorso] ?? null;
        if ($azione === null) {
            http_response_code(404);
            echo "Pagina non trovata";
            return;
        }
        [$classe, $nome] = $azione;
        (new $classe())->$nome();
    }
}
