<?php
/**
 * Dependency Injection Container
 *
 * @package UltraLMS
 */

namespace UltraLMS\Core;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Simple dependency injection container
 */
class Container {
    /**
     * Container instances
     *
     * @var array
     */
    private $instances = [];

    /**
     * Bind a class or interface to the container
     *
     * @param string $abstract Abstract class or interface
     * @param mixed $concrete Concrete implementation
     * @return void
     */
    public function bind(string $abstract, $concrete): void {
        $this->instances[$abstract] = $concrete;
    }

    /**
     * Get a service from the container
     *
     * @param string $abstract
     * @return mixed
     * @throws \Exception
     */
    public function get(string $abstract) {
        if (!isset($this->instances[$abstract])) {
            // Try to auto-resolve
            if (class_exists($abstract)) {
                $this->instances[$abstract] = $this->resolve($abstract);
            } else {
                throw new \Exception("Service {$abstract} not found in container");
            }
        }

        if (is_callable($this->instances[$abstract])) {
            return $this->instances[$abstract]($this);
        }

        return $this->instances[$abstract];
    }

    /**
     * Resolve a class with its dependencies
     *
     * @param string $class
     * @return object
     * @throws \Exception
     */
    private function resolve(string $class): object {
        $reflection = new \ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new \Exception("Class {$class} is not instantiable");
        }

        $constructor = $reflection->getConstructor();

        if (is_null($constructor)) {
            return new $class();
        }

        $parameters = $constructor->getParameters();
        $dependencies = [];

        foreach ($parameters as $parameter) {
            $dependency = $parameter->getType();

            if (is_null($dependency)) {
                // Primitive type, try to get default value
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                } else {
                    throw new \Exception("Cannot resolve parameter: {$parameter->getName()}");
                }
            } else {
                $dependencies[] = $this->get($dependency->getName());
            }
        }

        return $reflection->newInstanceArgs($dependencies);
    }

    /**
     * Check if a service exists in the container
     *
     * @param string $abstract
     * @return bool
     */
    public function has(string $abstract): bool {
        return isset($this->instances[$abstract]) || class_exists($abstract);
    }

    /**
     * Make a new instance (always fresh)
     *
     * @param string $class
     * @return object
     */
    public function make(string $class): object {
        return $this->resolve($class);
    }
}