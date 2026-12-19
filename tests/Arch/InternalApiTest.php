<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Exceptions\TrickyApiException;

dataset('members the SDK builds', function (): iterable {
    $classesIn = static function (string $namespace): array {
        $classes = [];

        foreach (glob(sprintf('%s/../../src/%s/*.php', __DIR__, $namespace)) ?: [] as $file) {
            $class = sprintf('Fkrzski\TrickyApiSdk\%s\%s', $namespace, basename($file, '.php'));
            $classes[] = class_exists($class) ? $class : throw new LogicException(sprintf('%s declares no class of its name.', $file));
        }

        return $classes;
    };

    foreach ($classesIn('Dto') as $class) {
        yield "{$class}::__construct" => [$class, '__construct'];
        yield "{$class}::fromRecord" => [$class, 'fromRecord'];
    }

    foreach ($classesIn('Exceptions') as $class) {
        foreach (new ReflectionClass($class)->getMethods(ReflectionMethod::IS_STATIC) as $method) {
            if ($method->getDeclaringClass()->getName() === $class && ! $method->isPrivate()) {
                yield "{$class}::{$method->getName()}" => [$class, $method->getName()];
            }
        }
    }
});

test('members the SDK builds are internal', function (string $class, string $method): void {
    expect((string) new ReflectionMethod($class, $method)->getDocComment())->toContain('@internal');
})->with('members the SDK builds');

test('the root exception constructor stays public for custom exceptions', function (): void {
    expect((string) new ReflectionMethod(TrickyApiException::class, '__construct')->getDocComment())->not->toContain('@internal');
});
