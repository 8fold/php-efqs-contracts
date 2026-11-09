<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Attribute;

/**
 * Taxonomy marker and extension point for callable-kind attributes: the
 * decorated callable is a method. Carries no payload; specialized
 * attributes extend it, so consumers read the chain with a single
 * IS_INSTANCEOF reflection query. Not final by design. The DEFINITION
 * constant is the glossary's canonical content for the term — the
 * Glossary enum references it (see #150's emitter).
 */
#[Attribute(Attribute::TARGET_METHOD)]
class Method
{
    public const string DEFINITION = <<<'TEXT'
        a callable declared on a class; dispatched on the class or on an object. See static
        method and instance method.
        TEXT;
}
