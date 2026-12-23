<?php
/**
 * Description of StoreSyrveAccountRequestDTOTest.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\Tests\DTO\Request;

use Dotsplatform\CashbackApi\DTO\Request\StoreSyrveAccountRequestDTO;
use PHPUnit\Framework\TestCase;

class StoreSyrveAccountRequestDTOTest extends TestCase
{
    public function testExpectsNullAppGuestsCategoryWhenKeyIsAbsent(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 10,
            'apiLogin' => 'api-login',
            'organizationId' => 'organization-id',
        ]);

        $this->assertNull($dto->getAppGuestsCategoryId());
        $this->assertNull($dto->toArray()['appGuestsCategoryId']);
        $this->assertFalse($dto->isAppGuestsCategoryConfigured());
    }

    public function testExpectsAppGuestsCategoryInArray(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 0,
            'apiLogin' => 'api-login',
            'organizationId' => 'organization-id',
            'appGuestsCategoryId' => 'category-id',
        ]);

        $this->assertSame('category-id', $dto->getAppGuestsCategoryId());
        $this->assertSame('category-id', $dto->toArray()['appGuestsCategoryId']);
    }

    public function testIsAppGuestsCategoryConfiguredExpectsTrueWithoutWalletAndWhenInactive(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 0,
            'apiLogin' => 'api-login',
            'organizationId' => 'organization-id',
            'cashbackLoyaltyProgramWalletId' => null,
            'appGuestsCategoryId' => 'category-id',
        ]);

        $this->assertTrue($dto->isAppGuestsCategoryConfigured());
    }

    public function testIsAppGuestsCategoryConfiguredExpectsFalseWithoutApiLogin(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 10,
            'apiLogin' => null,
            'organizationId' => 'organization-id',
            'appGuestsCategoryId' => 'category-id',
        ]);

        $this->assertFalse($dto->isAppGuestsCategoryConfigured());
    }

    public function testIsAppGuestsCategoryConfiguredExpectsFalseWithoutOrganization(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 10,
            'apiLogin' => 'api-login',
            'organizationId' => null,
            'appGuestsCategoryId' => 'category-id',
        ]);

        $this->assertFalse($dto->isAppGuestsCategoryConfigured());
    }

    public function testExpectsDailyBalanceSyncOffWhenKeyIsAbsent(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 10,
        ]);

        $this->assertFalse($dto->isNeedToSyncUsersBalanceDaily());
        $this->assertFalse($dto->toArray()['syncUsersBalanceDaily']);
    }

    public function testExpectsDailyBalanceSyncInArray(): void
    {
        $dto = StoreSyrveAccountRequestDTO::fromArray([
            'accountId' => 15,
            'status' => 10,
            'syncUsersBalanceDaily' => true,
        ]);

        $this->assertTrue($dto->isNeedToSyncUsersBalanceDaily());
        $this->assertTrue($dto->toArray()['syncUsersBalanceDaily']);
    }
}
