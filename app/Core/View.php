<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $view, array $dados = [], string $layout = 'base'): void
    {
        $caminhoView = __DIR__ . '/../Views/' . $view . '.php';
        $caminhoLayout = __DIR__ . '/../Views/layouts/' . $layout . '.php';

        if (!is_file($caminhoView)) {
            throw new RuntimeException("View não encontrada: {$view}");
        }

        extract($dados, EXTR_SKIP);
        ob_start();
        require $caminhoView;
        $conteudo = (string) ob_get_clean();

        if (is_file($caminhoLayout)) {
            require $caminhoLayout;
        } else {
            echo $conteudo;
        }
    }

    public static function escapar(?string $valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = self::escapar(self::csrfToken());
        return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
    }
}
