<?php

declare(strict_types=1);

namespace Akira\QrCode\DataTypes;

use Akira\QrCode\Actions\BuildNanoStringAction;
use Akira\QrCode\Contracts\QrCodeDataTypeContract;
use Akira\QrCode\ValueObjects\NanoData;

final readonly class NanoDataType implements QrCodeDataTypeContract
{
    public function __construct(
        private NanoData $data,
        private BuildNanoStringAction $action
    ) {}

    public function __toString(): string
    {
        return $this->action->handle($this->data);
    }

    public static function fromValueObject(NanoData $data): self
    {
        return resolve(self::class, ['data' => $data]);
    }
}
