<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Taxonomy marker: the decorated callable is a method. Carries no payload;
 * the attribute class's own decorations declare what kind of method a
 * specialized attribute marks (see StaticMethod, NamedConstructor).
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final class Method
{
}
