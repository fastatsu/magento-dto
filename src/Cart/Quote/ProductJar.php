<?php

namespace Fastatsu\MagentoDto\Cart\Quote;

use Fastatsu\DataMate\Helper\DtoTrait;
use Fastatsu\DataMate\Helper\JarTrait;

/**
 * @implements \Fastatsu\DataMate\ItemJar<Product>
 */
class ProductJar implements \Fastatsu\DataMate\ItemJar
{
    use DtoTrait;
    /** @use JarTrait<Product> */
    use JarTrait;

    private array $byId = [];

    /**
     * @param Product[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly bool  $fragile,
    )
    {
        $this->initialize();
    }

    private function initialize(): void
    {
        foreach ($this->items as $item) {
            $id = (int)($item->id());
            if ($id === 0) {
                $this->fragile || throw new \ValueError("Cart product id cannot be 0|null");
            } else {
                $this->byId[$id] = $item;
            }
        }
    }

    public function __wakeup(): void
    {
        $this->initialize();
    }

}
