<?php

declare(strict_types=1);

use Akira\QrCode\DataTypes\NanoDataType;
use Akira\QrCode\Support\DataTypeMapper;
use Akira\QrCode\ValueObjects\NanoData;

it('generates a Nano QR payload with only the address', function (): void {
    $nanoData = NanoData::create('nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3');
    $dataType = NanoDataType::fromValueObject($nanoData);

    expect((string) $dataType)->toBe('nano:nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3');
});

it('generates a Nano QR payload with amount in raw, label and message', function (): void {
    $nanoData = NanoData::create(
        'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
        '1000000000000000000000000000000',
        'Developers Fund',
        'Donate Now'
    );
    $dataType = NanoDataType::fromValueObject($nanoData);

    expect((string) $dataType)->toBe('nano:nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3?amount=1000000000000000000000000000000&label=Developers%20Fund&message=Donate%20Now');
});

it('accepts the legacy xrb_ prefix', function (): void {
    $nanoData = NanoData::create('xrb_1111111111111111111111111111111111111111111111111111hifc8npp');

    expect((string) NanoDataType::fromValueObject($nanoData))->toBe('nano:xrb_1111111111111111111111111111111111111111111111111111hifc8npp');
});

it('maps dynamic Nano calls', function (): void {
    $payload = DataTypeMapper::createFromMethod('nano', [
        'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
        '1000',
        ['label' => 'Donation'],
    ]);

    expect($payload)->toBe('nano:nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3?amount=1000&label=Donation');

    $payload = DataTypeMapper::createFromMethod('xno', [
        'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
        1000,
    ]);

    expect($payload)->toBe('nano:nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3?amount=1000');
});

it('throws an exception for an invalid Nano address', function (string $address): void {
    NanoData::create($address);
})->with([
    '',
    'ltcaddress',
    'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuoh3',
    'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohl3',
    'nano_4t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
])->throws(InvalidArgumentException::class, 'Invalid Nano address');

it('throws an exception when the Nano amount is not a positive whole number of raw', function (string $amount): void {
    NanoData::create('nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3', $amount);
})->with(['0', '000', '-1', '1.5', '1e30', 'ten', ''])->throws(InvalidArgumentException::class, 'Nano amount must be a whole number of raw greater than 0');
