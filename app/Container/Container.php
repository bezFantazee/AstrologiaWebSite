<?php

declare(strict_types=1);
namespace App\Container;

use RuntimeException;

class Container {
    private array $bindings = [];

    public function set(
        string $abstract,
        callable $factory
    ): void {
        $this->bindings[$abstract] = $factory;
    }

    public function get(string $abstract): object {
        if(!isset($this->bindings[$abstract])) {
            throw new RuntimeException(
                "Dependency {$abstract} is not registered"
            );
        }

        return ($this->bindings[$abstract])($this);
    }
}