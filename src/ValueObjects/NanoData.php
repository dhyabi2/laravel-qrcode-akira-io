<?php

declare(strict_types=1);

namespace Akira\QrCode\ValueObjects;

use InvalidArgumentException;

final readonly class NanoData
{
    /**
     * @param  string|null  $amount  Amount in raw, the unit the Nano URI standard uses (1 XNO = 10^30 raw)
     */
    public function __construct(
        public string $address,
        public ?string $amount = null,
        public ?string $label = null,
        public ?string $message = null
    ) {
        throw_unless(preg_match('/^(nano|xrb)_[13][13-9a-km-uw-z]{59}$/', $address), InvalidArgumentException::class, "Invalid Nano address: {$address}");

        throw_if($amount !== null && (preg_match('/^\d+$/', $amount) !== 1 || mb_ltrim($amount, '0') === ''), InvalidArgumentException::class, 'Nano amount must be a whole number of raw greater than 0');
    }

    public static function create(
        string $address,
        ?string $amount = null,
        ?string $label = null,
        ?string $message = null
    ): self {
        return new self($address, $amount, $label, $message);
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return array_filter([
            'amount' => $this->amount,
            'label' => $this->label,
            'message' => $this->message,
        ], fn (?string $parameterValue): bool => $parameterValue !== null);
    }
}
