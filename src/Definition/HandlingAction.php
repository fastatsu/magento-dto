<?php

namespace Fastatsu\MagentoDto\Definition;

use Fastatsu\DataMate\Helper\StringEnumTrait;

enum HandlingAction: string
{
    use StringEnumTrait;

    case Package = 'P';
    case Order = 'O';
}
