<?php
/**
 * Description of QueueSyrveAppGuestsCategoryAssignmentsResponse.php
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\CashbackApi\DTO\Response\Syrve;

class QueueSyrveAppGuestsCategoryAssignmentsResponse
{
    protected function __construct(
        private bool $isConfigured,
        private int $queuedCount,
        private int $alreadyAssignedCount,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new static(
            $data['isConfigured'] ?? false,
            $data['queuedCount'] ?? 0,
            $data['alreadyAssignedCount'] ?? 0,
        );
    }

    public function toArray(): array
    {
        return [
            'isConfigured' => $this->isConfigured,
            'queuedCount' => $this->queuedCount,
            'alreadyAssignedCount' => $this->alreadyAssignedCount,
        ];
    }

    public function isConfigured(): bool
    {
        return $this->isConfigured;
    }

    public function getQueuedCount(): int
    {
        return $this->queuedCount;
    }

    public function getAlreadyAssignedCount(): int
    {
        return $this->alreadyAssignedCount;
    }
}
