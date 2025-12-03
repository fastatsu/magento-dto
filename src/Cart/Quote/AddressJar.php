<?php

namespace Fastatsu\MagentoDto\Cart\Quote;

use Fastatsu\DataMate\Helper\DtoTrait;
use Fastatsu\DataMate\Helper\JarTrait;

/**
 * @implements \Fastatsu\DataMate\ItemJar<Address>
 */
class AddressJar implements \Fastatsu\DataMate\ItemJar
{
    use DtoTrait;
    /** @use JarTrait<Address> */
    use JarTrait;

    private array $byId = [];
    private array $byParentItemId = [];

    /**
     * @param Address[] $items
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
                $this->fragile || throw new \ValueError("Cart quote address id cannot be 0|null");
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
