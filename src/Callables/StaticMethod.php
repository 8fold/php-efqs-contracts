<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Eightfold\EfqsContracts\Callables\Method;


use Attribute;
use Eightfold\EfqsContracts\SubclassRationale;

/**
 * Taxonomy marker: the decorated callable is a static method. Extends
 * Method, so one IS_INSTANCEOF read against Method matches. The DEFINITION
 * constant is the glossary's canonical content for the term.
 */
#[SubclassRationale('Non-final static-method slot in the callables taxonomy; NamedConstructor extends it.')]
#[Attribute(Attribute::TARGET_METHOD)]
class StaticMethod extends Method
{
    public const string DEFINITION = <<<'TEXT'
        a method declared `static`, dispatched on the class itself (`Name::method()`); has no
        `$this`.
        TEXT;
}
