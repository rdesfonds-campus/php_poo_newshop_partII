<?php

// ============================================================
//  C11 — Pattern MVC : Router
//  Dirige chaque URL vers le bon Controller + action.
//  Supporte les segments dynamiques  /products/42
// ============================================================

class Router
{
    /** @var array<string, array{controller: string, action: string}> */
    private array $routes = [];

    /** Enregistre une route GET */
    public function get(string $pattern, string $controller, string $action): void
    {
        $this->routes['GET'][$pattern] = compact('controller', 'action');
    }

    /** Enregistre une route POST */
    public function post(string $pattern, string $controller, string $action): void
    {
        $this->routes['POST'][$pattern] = compact('controller', 'action');
    }

    /**
     * Analyse l'URI et appelle le bon controller.
     * Les segments {id} sont capturés et passés à l'action.
     */
    public function dispatch(string $uri, string $method = 'GET'): void
    {
        $uri    = strtok($uri, '?'); // ignorer la query string
        $method = strtoupper($method);
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $pattern => $target) {
            // Convertir /products/{id} en regex
            $regex = '#^' . preg_replace('#\{[^}]+\}#', '(\d+)', $pattern) . '$#';

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches); // retirer la correspondance globale
                $controller = new $target['controller']();
                $action     = $target['action'];
                $controller->$action(...$matches);
                return;
            }
        }

        // Aucune route trouvée → 404
        http_response_code(404);
        echo '<h1>404 — Page introuvable</h1>';
    }
}
