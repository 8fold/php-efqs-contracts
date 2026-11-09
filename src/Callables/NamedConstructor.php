<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Marks a static method as an intentional construction path for its class
 * (see the glossary's named constructor entry). Extends StaticMethod, so
 * the taxonomy chain resolves by reflection; call sites carry the single
 * attribute.
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class NamedConstructor extends StaticMethod
{
}
