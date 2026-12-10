<?php
/**
 * Description of QueueSyrveAppGuestsCategoryAssignmentsRequestDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\Tests\DTO\Request\Syrve;

use Dotsplatform\CashbackApi\DTO\Request\Syrve\QueueSyrveAppGuestsCategoryAssignmentsRequestDTO;
use PHPUnit\Framework\TestCase;

class QueueSyrveAppGuestsCategoryAssignmentsRequestDTOTest extends TestCase
{
    public function testToArrayExpectsOnlyCustomers(): void
    {
        $customers = [
            ['token' => 'user-token', 'phone' => '+380501234567'],
        ];

        $dto = QueueSyrveAppGuestsCategoryAssignmentsRequestDTO::fromArray([
            'accountId' => 15,
            'customers' => $customers,
        ]);

        $this->assertSame(['customers' => $customers], $dto->toArray());
        $this->assertSame(15, $dto->getAccountId());
    }
}
