<?php
declare(strict_types=1);

namespace App\Controllers;

abstract class Controller
{
    /** Disegna pages/$pagina.php dentro layouts/$layout.php. */
    protected function render(string $pagina, array $dati = [], string $layout = "main"): void
    {
        extract($dati);
        $csrf = $this->csrf();
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);
        // lo specchio: pages/dashboard.php  <->  assets/js/pages/dashboard.js, se esiste
        $scriptPagina = is_file(PUBLIC_DIR . "/assets/js/pages/$pagina.js") ? "/assets/js/pages/$pagina.js" : null;

        ob_start();
        require APP_DIR . "/Views/pages/$pagina.php";
        $contenuto = ob_get_clean();

        require APP_DIR . "/Views/layouts/$layout.php";
    }

    protected function json(mixed $dati, int $stato = 200): void
    {
        http_response_code($stato);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($dati, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    protected function redirect(string $url): void
    {
        header("Location: $url", true, 302);
    }

    protected function utente(): ?array
    {
        return $_SESSION["utente"] ?? null;
    }

    protected function csrf(): string
    {
        return $_SESSION["csrf"] ??= bin2hex(random_bytes(16));
    }

    /** Le richieste fetch portano il token nell'intestazione X-CSRF-Token (lo aggiunge core/http.js). */
    protected function csrfValido(): bool
    {
        return hash_equals($this->csrf(), $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "");
    }

    protected function corpoJson(): array
    {
        return json_decode(file_get_contents("php://input") ?: "{}", true) ?? [];
    }
}
