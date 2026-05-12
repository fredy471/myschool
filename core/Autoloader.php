<?php

namespace Core;

class Autoloader
{

    public static function register(): void
    {
        spl_autoload_register(function (string $className): void {

            // Mapping namespaces → dossiers
            $namespaces = [
                'Core\\'            => ROOT_PATH . 'core/',
                'App\\Controllers\\admin\\' => APP_PATH  . 'controllers/admin/',
                'App\\Controllers\\user\\'  => APP_PATH  . 'controllers/user/',
                'App\\Controllers\\'       => APP_PATH  . 'controllers/',
                'App\\Models\\'     => APP_PATH  . 'models/',
            ];

            foreach ($namespaces as $namespace => $dir) {
                if (str_starts_with($className, $namespace)) {

                    // Retire le namespace et construit le chemin
                    $class = str_replace($namespace, '', $className);
                    $file  = $dir . $class . '.php';

                    if (file_exists($file)) {
                        require_once $file;
                        return;
                    }
                }
            }
        });
    }
}
