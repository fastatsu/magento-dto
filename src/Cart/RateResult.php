<?php

namespace Fastatsu\MagentoDto\Cart;

use Fastatsu\DataMate\Helper\DtoTrait;
use Fastatsu\DataMate\Helper\JarTrait;

/**
 * @implements \Fastatsu\DataMate\ItemJar<RateMethod|RateError>
 */
class RateResult implements \Fastatsu\DataMate\ItemJar
{
    use DtoTrait;
    /** @use JarTrait<RateMethod|RateError> */
    use JarTrait;

    private array $byId = [];

    /**
     * @param RateMethod|RateError[] $items
     */
    public function __construct(
        public readonly array $items = [],
        public readonly bool  $error = false,
    )
    {
        $this->initialize();
    }

    private function initialize(): void
    {
        foreach ($this->items as $rate) {
            $id = $rate->id();
            if ($id !== null) {
                $this->byId[$id] = $rate;
            }
        }
    }

    public function __wakeup(): void
    {
        $this->initialize();
    }

    public function append(RateItem|RateResult|array $result): self
    {
        $error = $this->error;
        $rates = $this->items;
        if ($result instanceof RateItem) {
            $rates = array_merge($this->items, [$result]);
            if ($result instanceof RateError) {
                $error = true;
            }
        } elseif ($result instanceof RateResult || is_array($result)) {
            if ($result instanceof RateResult) {
                $result = $result->items;
            }
            $error = array_reduce($result, fn ($e, $i) => $e || $i instanceof RateError, $error);
            $rates = array_merge($this->items, $result);
        }
        return $this->cloneWith(error: $error, items: $rates);
    }

}
