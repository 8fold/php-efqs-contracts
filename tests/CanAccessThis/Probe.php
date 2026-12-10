<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Tests\CanAccessThis;

use Eightfold\EfqsContracts\CanAccessThis;

#[CanAccessThis]
final class Probe
{
    #[CanAccessThis]
    public string $plainProperty = 'plain';

    // phpcs:disable PSR2.Classes.PropertyDeclaration -- PHPCS 4.0.4 misreads PHP 8.4 property hook bodies as property declarations.
    #[CanAccessThis]
    public string $hookedProperty = 'hooked' {
        get => $this->hookedProperty;
        set => $value;
    }

    #[CanAccessThis]
    public string $virtualProperty {
        #[CanAccessThis]
        get => 'virtual';
    }
    // phpcs:enable PSR2.Classes.PropertyDeclaration

    #[CanAccessThis]
    public function methodWithThisAccess(): string
    {
        return $this->plainProperty;
    }
}
