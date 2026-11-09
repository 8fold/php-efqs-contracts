<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Taxonomy marker: the decorated callable is a static method. Extends
 * Method, so one IS_INSTANCEOF read against Method matches.
 */
#[Attribute(Attribute::TARGET_METHOD)]
class StaticMethod extends Method
{
}
