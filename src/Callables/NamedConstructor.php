<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Marks a static method as an intentional construction path for its class
 * (see the glossary's named constructor entry). The taxonomy stack
 * (Method, StaticMethod) decorates this attribute class, so call sites
 * carry the single attribute. Taxonomy markers target both methods and
 * classes: they decorate consumers' methods and each other's classes.
 */
#[Attribute(Attribute::TARGET_METHOD)]
#[Method]
#[StaticMethod]
final class NamedConstructor
{
}
