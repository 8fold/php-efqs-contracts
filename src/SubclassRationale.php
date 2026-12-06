<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final class SubclassRationale
{
    public function __construct(public readonly string $rationale)
    {
    }
}
