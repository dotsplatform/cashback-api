<?php
/**
 * Description of SyrveCustomerCategoryOptionsList.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\DTO\Response\Syrve\CustomerCategories;

use Illuminate\Support\Collection;

/**
 * @extends Collection<int, SyrveCustomerCategoryOptionsListItem>
 */
class SyrveCustomerCategoryOptionsList extends Collection
{
    public static function fromArray(array $data): static
    {
        return new static(array_map(fn(array $item) => SyrveCustomerCategoryOptionsListItem::fromArray($item), $data));
    }
}
