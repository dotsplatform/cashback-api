<?php
/**
 * Description of SyrveCustomerCategoryOptionsListTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\Tests\DTO\Response\Syrve\CustomerCategories;

use Dotsplatform\CashbackApi\DTO\Response\Syrve\CustomerCategories\SyrveCustomerCategoryOptionsList;
use PHPUnit\Framework\TestCase;

class SyrveCustomerCategoryOptionsListTest extends TestCase
{
    public function testFromArrayExpectsItems(): void
    {
        $options = SyrveCustomerCategoryOptionsList::fromArray([
            ['id' => 'category-id', 'name' => 'Гості з застосунку', 'isActive' => true],
        ]);

        $this->assertCount(1, $options);
        $this->assertSame('category-id', $options->first()?->getId());
        $this->assertSame('Гості з застосунку', $options->first()?->getName());
        $this->assertTrue($options->first()?->isActive());
        $this->assertSame([
            ['id' => 'category-id', 'name' => 'Гості з застосунку', 'isActive' => true],
        ], $options->toArray());
    }
}
