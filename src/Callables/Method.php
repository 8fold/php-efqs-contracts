<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Taxonomy marker and extension point for callable-kind attributes: the
 * decorated callable is a method. Carries no payload; specialized
 * attributes extend it, so consumers read the chain with a single
 * IS_INSTANCEOF reflection query. Not final by design.
 */
#[Attribute(Attribute::TARGET_METHOD)]
class Method
{
}
