<?php
/**
 * Description of SyrveCustomerCategoryOptionsListItem.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\DTO\Response\Syrve\CustomerCategories;

use Illuminate\Contracts\Support\Arrayable;

class SyrveCustomerCategoryOptionsListItem implements Arrayable
{
    protected function __construct(
        private string $id,
        private string $name,
        private bool $isActive,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new static(
            $data['id'],
            $data['name'],
            $data['isActive'] ?? false,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'isActive' => $this->isActive(),
        ];
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }
}
