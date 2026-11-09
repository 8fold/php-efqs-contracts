<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Tests\Callables;

use Eightfold\EfqsContracts\Callables\NamedConstructor;

final class ProbeFactory
{
    #[NamedConstructor]
    public static function create(): self
    {
        return new self();
    }
}
