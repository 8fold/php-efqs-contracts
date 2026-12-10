<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Callables;

use Eightfold\EfqsContracts\Callables\StaticMethod;


use Attribute;
use Eightfold\EfqsContracts\SubclassRationale;

/**
 * Marks a static method as an intentional construction path for its class.
 * Extends StaticMethod, so the taxonomy chain resolves by reflection; call
 * sites carry the single attribute. The DEFINITION constant is the
 * glossary's canonical content for the term.
 */
#[SubclassRationale('Final named-constructor slot in the callables taxonomy.')]
#[Attribute(Attribute::TARGET_METHOD)]
final class NamedConstructor extends StaticMethod
{
    public const string DEFINITION = <<<'TEXT'
        a static method that constructs and returns a new instance (for example
        `User::fromArray($row)`), offered alongside or instead of `__construct`. Also called a
        static factory method. The term matters for convention scope: "constructor" vocabulary
        spans both `__construct` and named constructors, so conventions reserve "Construct" for the
        magic method alone.
        TEXT;
}
