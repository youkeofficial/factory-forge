<?php

require_once "../vendor/autoload.php";

use App\Core\Http\Response;
use App\Core\Router;

function listDirectory(string $dir, int $level = 0): string
{
    if (!is_dir($dir)) {
        echo str_repeat("\t", $level) . "Le chemin n'est pas un dossier.\n";
        return "";
    }

    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;

        $path = $dir . DIRECTORY_SEPARATOR . $item;
        echo str_repeat("\t", $level) . "- " . $item . "\n";

        if (is_dir($path)) {
            // Appel récursif pour les sous-dossiers
            listDirectory($path, $level + 1);
        }
    }
    return "";
}



Router::get("/", function () {
    return Response::view('accueil', []);
});

Router::get("home", function () {
    echo "Bienvenue sur la page home !";
});
Router::get('user/{id}', function ($request, $params) {
    $id = $params['id'] ?? null;
    return  Response::json(['message' => "User ID: $id"]);
});

// Route POST dynamique
Router::get('post/{slug}', function ($request, $params) {
    $slug = $params['slug'] ?? 'none';
    $title = $request->input('title', 'Sans titre');
    // return Response::text(listDirectory('../src/'));
    return Response::view('accueil', ['slug' => $slug, 'title' => $title]);
});

// Controller avec paramètres
class UserController
{
    public function show($request, $params)
    {
        $id = $params['id'] ?? null;
        return Response::text("Controller: user id = $id");
    }
}

Router::get('user/{id}', [UserController::class, 'show']);

Router::dispatch();
