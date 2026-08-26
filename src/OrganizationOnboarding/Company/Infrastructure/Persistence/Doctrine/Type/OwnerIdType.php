<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Infrastructure\Persistence\Doctrine\Type;

use App\OrganizationOnboarding\Company\Domain\OwnerId;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\GuidType;

final class OwnerIdType extends GuidType
{
    public const string NAME = 'owner_id';

    #[\Override]
    public function convertToDatabaseValue(
        mixed $value,
        AbstractPlatform $platform,
    ): ?string {
        if ($value === null) {
            return null;
        }

        if (!$value instanceof OwnerId) {
            throw InvalidType::new(
                $value,
                self::NAME,
                [OwnerId::class, 'null'],
            );
        }

        return $value->value();
    }

    #[\Override]
    public function convertToPHPValue(
        mixed $value,
        AbstractPlatform $platform,
    ): ?OwnerId {
        if ($value === null || $value instanceof OwnerId) {
            return $value;
        }

        if (!is_string($value)) {
            throw InvalidType::new(
                $value,
                self::NAME,
                ['string', OwnerId::class, 'null'],
            );
        }

        return OwnerId::fromString($value);
    }
}
