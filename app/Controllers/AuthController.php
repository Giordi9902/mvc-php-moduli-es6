<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

final class AuthController extends Controller
{
    public function form(): void
    {
        if ($this->utente() !== null) {
            $this->redirect("/dashboard");
            return;
        }
        $this->render("login", ["titolo" => "Accedi"], "auth");
    }

    public function login(): void
    {
        if (!$this->csrfValido()) {
            $this->json(["errore" => "Sessione scaduta: ricarica la pagina"], 403);
            return;
        }
        $dati = $this->corpoJson();
        $utente = User::verifica((string) ($dati["email"] ?? ""), (string) ($dati["password"] ?? ""));
        if ($utente === null) {
            $this->json(["errore" => "Email o password non validi"], 401);
            return;
        }
        session_regenerate_id(true);
        $_SESSION["utente"] = $utente;
        $_SESSION["flash"] = "Bentornata, {$utente["nome"]}";
        $this->json(["redirect" => "/dashboard"]);
    }

    public function logout(): void
    {
        if (!$this->csrfValido()) {
            $this->json(["errore" => "Sessione scaduta: ricarica la pagina"], 403);
            return;
        }
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION["flash"] = "Sei uscita dall'agenda";
        $this->json(["redirect" => "/login"]);
    }
}
