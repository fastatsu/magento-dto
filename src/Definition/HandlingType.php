<?php

namespace Fastatsu\MagentoDto\Definition;

use Fastatsu\DataMate\Helper\StringEnumTrait;

enum HandlingType: string
{
    use StringEnumTrait;

    case Percent = 'P';
    case Fixed = 'F';
}
