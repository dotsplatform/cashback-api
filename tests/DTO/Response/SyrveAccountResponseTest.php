<?php
/**
 * Description of SyrveAccountResponseTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\Tests\DTO\Response;

use Dotsplatform\CashbackApi\DTO\Response\SyrveAccountResponse;
use PHPUnit\Framework\TestCase;

class SyrveAccountResponseTest extends TestCase
{
    public function testExpectsNullAppGuestsCategoryFromOldCashbackResponse(): void
    {
        $response = SyrveAccountResponse::fromArray([
            'id' => 'syrve-account-id',
            'accountId' => '15',
            'status' => 10,
        ]);

        $this->assertNull($response->getAppGuestsCategoryId());
    }

    public function testExpectsAppGuestsCategory(): void
    {
        $response = SyrveAccountResponse::fromArray([
            'id' => 'syrve-account-id',
            'accountId' => '15',
            'status' => 10,
            'appGuestsCategoryId' => 'category-id',
        ]);

        $this->assertSame('category-id', $response->getAppGuestsCategoryId());
        $this->assertSame('category-id', $response->toArray()['appGuestsCategoryId']);
    }

    public function testExpectsDailyBalanceSyncOffFromOldCashbackResponse(): void
    {
        $response = SyrveAccountResponse::fromArray([
            'id' => 'syrve-account-id',
            'accountId' => '15',
            'status' => 10,
        ]);

        $this->assertFalse($response->isNeedToSyncUsersBalanceDaily());
    }

    public function testExpectsDailyBalanceSync(): void
    {
        $response = SyrveAccountResponse::fromArray([
            'id' => 'syrve-account-id',
            'accountId' => '15',
            'status' => 10,
            'syncUsersBalanceDaily' => true,
        ]);

        $this->assertTrue($response->isNeedToSyncUsersBalanceDaily());
        $this->assertTrue($response->toArray()['syncUsersBalanceDaily']);
    }
}
