<?php

namespace Fastatsu\MagentoDto\Cart;

use Fastatsu\DataMate\GreyData;

interface CartItem extends GreyData
{
    public function hashId(): int;
}
