<?php
/**
 * Description of QueueSyrveAppGuestsCategoryAssignmentsRequestDTO.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\DTO\Request\Syrve;

class QueueSyrveAppGuestsCategoryAssignmentsRequestDTO
{
    /**
     * @param array<int, array{token: string, phone: string}> $customers
     */
    protected function __construct(
        private int $accountId,
        private array $customers,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new static(
            $data['accountId'],
            $data['customers'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'customers' => $this->customers,
        ];
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    /**
     * @return array<int, array{token: string, phone: string}>
     */
    public function getCustomers(): array
    {
        return $this->customers;
    }
}
