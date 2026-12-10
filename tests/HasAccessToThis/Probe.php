<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts\Tests\HasAccessToThis;

use Eightfold\EfqsContracts\HasAccessToThis;

#[HasAccessToThis]
final class Probe
{
    #[HasAccessToThis]
    public string $plainProperty = 'plain';

    // phpcs:disable PSR2.Classes.PropertyDeclaration -- PHPCS 4.0.4 misreads PHP 8.4 property hook bodies as property declarations.
    #[HasAccessToThis]
    public string $hookedProperty = 'hooked' {
        get => $this->hookedProperty;
        set => $value;
    }

    #[HasAccessToThis]
    public string $virtualProperty {
        #[HasAccessToThis]
        get => 'virtual';
    }
    // phpcs:enable PSR2.Classes.PropertyDeclaration

    #[HasAccessToThis]
    public function methodWithThisAccess(): string
    {
        return $this->plainProperty;
    }
}
