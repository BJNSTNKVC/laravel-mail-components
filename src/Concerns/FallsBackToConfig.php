<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Concerns;

use ReflectionMethod;

trait FallsBackToConfig
{
    /**
     * Resolve the component, leaving out props without a value.
     *
     * @param  array<string, mixed>  $data
     */
    public static function resolve($data): static
    {
        foreach ((new ReflectionMethod(static::class, '__construct'))->getParameters() as $parameter) {
            $value = $data[$parameter->name] ?? null;

            // Blank is a value only for props that can be empty.
            $blank = $value === null || ($value === '' && ! $parameter->allowsNull());

            if ($blank && $parameter->isDefaultValueAvailable()) {
                unset($data[$parameter->name]);
            }
        }

        return parent::resolve($data);
    }
}
