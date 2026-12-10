<?php

declare(strict_types=1);

namespace Eightfold\EfqsContracts;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::TARGET_PROPERTY)]
final class HasAccessToThis
{
}
