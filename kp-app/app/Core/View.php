<?php
declare(strict_types=1);

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $content = self::capture($view, $data);
        echo self::capture("layouts/$layout", $data + ['content' => $content]);
    }

    private static function capture(string $view, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require APP_PATH . "/views/$view.php";
        return (string) ob_get_clean();
    }
}
