<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Compito;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $utente = $this->utente();
        if ($utente === null) {
            $this->redirect("/login");
            return;
        }
        $this->render("dashboard", ["titolo" => "Dashboard", "utente" => $utente], "admin");
    }

    /** Il JSON che pages/dashboard.js chiede dopo che la pagina è arrivata. */
    public function stats(): void
    {
        $utente = $this->utente();
        if ($utente === null) {
            $this->json(["errore" => "Accesso richiesto"], 401);
            return;
        }
        $this->json(Compito::riepilogo($utente["id"]));
    }
}
