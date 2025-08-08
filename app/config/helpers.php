<?php
function dd($data)
{
    echo "<pre>";
    var_dump($data);
    die;
    echo "</pre>";
}


function render_view($view, $layoutPath, $data = [])
{
    extract($data);
    $viewFile = ROOT_PATH . "/templates/views/{$view}.html.php";

    if (!file_exists($viewFile)) {
        throw new Exception("View {$view} not found");
    }

    // dumpDie($viewFile);

    // Capture du contenu
    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    // Layout par défaut
    $layoutFile = ROOT_PATH . "/templates/layout/{$layoutPath}.html.php";
    if (file_exists($layoutFile)) {
        require $layoutFile;
    } else {
        echo $content;
    }
}


function include_component(string $component, array $data = [])
{
    extract($data);
    include $_ENV['ROOT_PATH'] . "/views/components/{$component}.php";
}

function include_required($component, $data = [])
{
    extract($data);
    include $_ENV['ROOT_PATH'] . "/includes/{$component}.php";
}

function redirect(string $url)
{
    header('Location: ' . $_ENV["WEB_ROOT"] . $url);
    exit;
}

function redirect_to(string $path = '/', array $queryParams = [], int $httpCode = 302): void
{
    $url = rtrim($path, '/');

    if (!empty($queryParams)) {
        $url .= '?' . http_build_query($queryParams);
    }
    if (headers_sent()) {
        throw new RuntimeException('Headers already sent, cannot redirect');
    }
    header('Location: ' . $_ENV["WEB_ROOT"] . $url, true, $httpCode);
    exit;
}

function asset(string $path): string
{
    return $_ENV['WEB_ROOT'] . '/assets/' . $path;
}

function url(string $path): string
{
    return $_ENV['WEB_ROOT'] . '/' . ltrim($path, '/');
}

function session(): \App\Core\Session
{
    return \App\Core\Session::getInstance();
}