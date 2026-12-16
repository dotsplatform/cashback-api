<?php
/**
 * Description of QueueSyrveAppGuestsCategoryAssignmentsResponseTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\Tests\DTO\Response\Syrve;

use Dotsplatform\CashbackApi\DTO\Response\Syrve\QueueSyrveAppGuestsCategoryAssignmentsResponse;
use PHPUnit\Framework\TestCase;

class QueueSyrveAppGuestsCategoryAssignmentsResponseTest extends TestCase
{
    public function testExpectsCounts(): void
    {
        $response = QueueSyrveAppGuestsCategoryAssignmentsResponse::fromArray([
            'isConfigured' => true,
            'queuedCount' => 3,
            'alreadyAssignedCount' => 2,
        ]);

        $this->assertTrue($response->isConfigured());
        $this->assertSame(3, $response->getQueuedCount());
        $this->assertSame(2, $response->getAlreadyAssignedCount());
    }

    public function testExpectsNotConfiguredForEmptyResponse(): void
    {
        $response = QueueSyrveAppGuestsCategoryAssignmentsResponse::fromArray([]);

        $this->assertFalse($response->isConfigured());
        $this->assertSame(0, $response->getQueuedCount());
    }
}
