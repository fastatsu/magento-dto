<?php

namespace Fastatsu\MagentoDto\Product;

use Fastatsu\DataMate\Helper\DtoTrait;

class LinkTypeAttribute
{
    use DtoTrait;

    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly string $data_type,
    )
    {
    }
}
