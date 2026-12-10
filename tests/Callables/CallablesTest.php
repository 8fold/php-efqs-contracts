<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Tests\Callables;

use Eightfold\EfqsContracts\Tests\Callables\ProbeFactory;


use Eightfold\EfqsContracts\Callables\InstanceMethod;
use Eightfold\EfqsContracts\Callables\Method;
use Eightfold\EfqsContracts\Callables\NamedConstructor;
use Eightfold\EfqsContracts\Callables\StaticMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionMethod;
use Eightfold\EfqsContracts\SubclassRationale;

#[SubclassRationale('PHPUnit test harness requires extending the test case base.')]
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
    public function the_taxonomy_is_an_inheritance_chain(): void
    {
        self::assertTrue((new ReflectionClass(NamedConstructor::class))->isSubclassOf(StaticMethod::class));
        self::assertTrue((new ReflectionClass(StaticMethod::class))->isSubclassOf(Method::class));
        self::assertTrue((new ReflectionClass(InstanceMethod::class))->isSubclassOf(Method::class));
    }

    #[Test]
    public function one_is_instanceof_read_resolves_the_whole_chain(): void
    {
        $attributes = (new ReflectionMethod(ProbeFactory::class, 'create'))
            ->getAttributes(Method::class, ReflectionAttribute::IS_INSTANCEOF);

        self::assertCount(1, $attributes);
        self::assertSame(NamedConstructor::class, $attributes[0]->getName());
    }

    #[Test]
    public function extension_points_are_open_and_the_leaves_are_final(): void
    {
        self::assertFalse((new ReflectionClass(Method::class))->isFinal());
        self::assertFalse((new ReflectionClass(StaticMethod::class))->isFinal());
        self::assertTrue((new ReflectionClass(NamedConstructor::class))->isFinal());
        self::assertTrue((new ReflectionClass(InstanceMethod::class))->isFinal());
    }
}
