<?php
/**
 * Description of StorePosterAccountRequestDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Oleksandr Polosmak <o.polosmak@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\DTO\Request;


class StoreSyrveAccountRequestDTO
{
    protected function __construct(
        private int $accountId,
        private int $status,
        private ?string $apiLogin,
        private ?string $organizationId,
        private ?string $cashbackLoyaltyProgramWalletId,
        private bool $syncUsersToSyrveOnRegister,
        private ?string $appGuestsCategoryId,
        private bool $syncUsersBalanceDaily,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new static(
            $data['accountId'],
            $data['status'],
            $data['apiLogin'] ?? null,
            $data['organizationId'] ?? null,
            $data['cashbackLoyaltyProgramWalletId'] ?? null,
            $data['syncUsersToSyrveOnRegister'] ?? true,
            $data['appGuestsCategoryId'] ?? null,
            $data['syncUsersBalanceDaily'] ?? false,
        );
    }

    public function toArray(): array
    {
        return [
            'accountId' => $this->accountId,
            'status' => $this->status,
            'apiLogin' => $this->apiLogin,
            'organizationId' => $this->organizationId,
            'cashbackLoyaltyProgramWalletId' => $this->cashbackLoyaltyProgramWalletId,
            'syncUsersToSyrveOnRegister' => $this->syncUsersToSyrveOnRegister,
            'appGuestsCategoryId' => $this->appGuestsCategoryId,
            'syncUsersBalanceDaily' => $this->syncUsersBalanceDaily,
        ];
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getApiLogin(): ?string
    {
        return $this->apiLogin;
    }

    public function getOrganizationId(): ?string
    {
        return $this->organizationId;
    }

    public function getCashbackLoyaltyProgramWalletId(): ?string
    {
        return $this->cashbackLoyaltyProgramWalletId;
    }

    public function isNeedToSyncUsersToSyrveOnRegister(): bool
    {
        return $this->syncUsersToSyrveOnRegister;
    }

    public function isNeedToSyncUsersBalanceDaily(): bool
    {
        return $this->syncUsersBalanceDaily;
    }

    public function getAppGuestsCategoryId(): ?string
    {
        return $this->appGuestsCategoryId;
    }

    public function isAppGuestsCategoryConfigured(): bool
    {
        if (! $this->getApiLogin()) {
            return false;
        }

        if (! $this->getOrganizationId()) {
            return false;
        }

        return (bool) $this->getAppGuestsCategoryId();
    }
}