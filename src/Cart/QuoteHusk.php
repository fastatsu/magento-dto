<?php

namespace Fastatsu\MagentoDto\Cart;

use Fastatsu\DataMate\Dto;
use Fastatsu\DataMate\Helper\DtoTrait;

class QuoteHusk implements Dto
{
    use DtoTrait;

    public function __construct(
        public readonly Quote $quote,
    )
    {
    }

}
