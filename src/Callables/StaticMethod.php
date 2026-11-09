<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Taxonomy marker: the decorated callable is a static method. The attribute
 * class is itself decorated with Method, declaring the classification once;
 * consumers write the single specialized attribute.
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
#[Method]
final class StaticMethod
{
}
