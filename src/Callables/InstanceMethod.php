<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Eightfold\EfqsContracts\Callables\Method;

use Attribute;
use Eightfold\EfqsContracts\HasAccessToThis;
use Eightfold\EfqsContracts\SubclassRationale;

/**
 * Taxonomy marker: the decorated callable is an instance method. Extends
 * Method, so one IS_INSTANCEOF read against Method matches. The DEFINITION
 * constant is the glossary's canonical content for the term.
 */
#[HasAccessToThis]
#[SubclassRationale('Final instance-method slot in the callables taxonomy.')]
#[Attribute(Attribute::TARGET_METHOD)]
final class InstanceMethod extends Method
{
    public const string DEFINITION = <<<'TEXT'
        a non-static method, dispatched on an object (`$obj->method()`); has `$this`.
        TEXT;
}
