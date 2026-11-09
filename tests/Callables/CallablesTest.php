<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Tests\Callables;

use Eightfold\EfqsContracts\Callables\Method;
use Eightfold\EfqsContracts\Callables\NamedConstructor;
use Eightfold\EfqsContracts\Callables\StaticMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionMethod;

final class CallablesTest extends TestCase
{
    #[Test]
    public function named_constructor_marks_the_factory_method(): void
    {
        $attributes = (new ReflectionMethod(ProbeFactory::class, 'create'))->getAttributes();

        self::assertContains(
            NamedConstructor::class,
            array_map(fn (ReflectionAttribute $attribute): string => $attribute->getName(), $attributes),
        );
    }

    #[Test]
    public function the_taxonomy_decorates_the_attribute_classes(): void
    {
        $namedConstructor = (new ReflectionClass(NamedConstructor::class))->getAttributes();
        $staticMethod = (new ReflectionClass(StaticMethod::class))->getAttributes();

        self::assertContains(
            Method::class,
            array_map(fn (ReflectionAttribute $attribute): string => $attribute->getName(), $namedConstructor),
        );
        self::assertContains(
            StaticMethod::class,
            array_map(fn (ReflectionAttribute $attribute): string => $attribute->getName(), $namedConstructor),
        );
        self::assertContains(
            Method::class,
            array_map(fn (ReflectionAttribute $attribute): string => $attribute->getName(), $staticMethod),
        );
    }

    #[Test]
    public function the_attributes_are_final(): void
    {
        self::assertTrue((new ReflectionClass(Method::class))->isFinal());
        self::assertTrue((new ReflectionClass(StaticMethod::class))->isFinal());
        self::assertTrue((new ReflectionClass(NamedConstructor::class))->isFinal());
    }
}
