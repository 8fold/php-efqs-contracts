<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Tests\CanAccessThis;

use Eightfold\EfqsContracts\CanAccessThis;
use Eightfold\EfqsContracts\SubclassRationale;
use Eightfold\EfqsContracts\Tests\CanAccessThis\Probe;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PropertyHookType;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;

#[SubclassRationale('PHPUnit test harness requires extending the test case base.')]
final class CanAccessThisTest extends TestCase
{
    /**
     * @param array<int, ReflectionAttribute<object>> $attributes
     * @return array<int, string>
     */
    private static function attributeNames(array $attributes): array
    {
        return array_map(
            fn (ReflectionAttribute $attribute): string => $attribute->getName(),
            $attributes,
        );
    }

    #[Test]
    public function decorates_a_class(): void
    {
        $attributes = (new ReflectionClass(Probe::class))->getAttributes();

        self::assertContains(CanAccessThis::class, self::attributeNames($attributes));
        self::assertInstanceOf(CanAccessThis::class, $attributes[0]->newInstance());
    }

    #[Test]
    public function decorates_a_method(): void
    {
        $attributes = (new ReflectionMethod(Probe::class, 'methodWithThisAccess'))->getAttributes();

        self::assertContains(CanAccessThis::class, self::attributeNames($attributes));
        self::assertInstanceOf(CanAccessThis::class, $attributes[0]->newInstance());
    }

    #[Test]
    public function decorates_a_plain_property(): void
    {
        $attributes = (new ReflectionProperty(Probe::class, 'plainProperty'))->getAttributes();

        self::assertContains(CanAccessThis::class, self::attributeNames($attributes));
        self::assertInstanceOf(CanAccessThis::class, $attributes[0]->newInstance());
    }

    #[Test]
    public function decorates_a_hooked_property(): void
    {
        $attributes = (new ReflectionProperty(Probe::class, 'hookedProperty'))->getAttributes();

        self::assertContains(CanAccessThis::class, self::attributeNames($attributes));
        self::assertInstanceOf(CanAccessThis::class, $attributes[0]->newInstance());
    }

    #[Test]
    public function decorates_a_virtual_property(): void
    {
        $attributes = (new ReflectionProperty(Probe::class, 'virtualProperty'))->getAttributes();

        self::assertContains(CanAccessThis::class, self::attributeNames($attributes));
        self::assertInstanceOf(CanAccessThis::class, $attributes[0]->newInstance());
    }

    #[Test]
    public function decorates_an_individual_hook_as_a_method_target(): void
    {
        $property = new ReflectionProperty(Probe::class, 'virtualProperty');

        self::assertCount(1, $property->getAttributes());

        $hook = $property->getHook(PropertyHookType::Get);
        self::assertNotNull($hook);

        $hookAttributes = $hook->getAttributes();
        self::assertContains(CanAccessThis::class, self::attributeNames($hookAttributes));
        self::assertInstanceOf(CanAccessThis::class, $hookAttributes[0]->newInstance());
    }
}
