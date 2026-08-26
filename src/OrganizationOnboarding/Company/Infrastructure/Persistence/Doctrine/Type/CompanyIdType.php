<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Infrastructure\Persistence\Doctrine\Type;

use App\OrganizationOnboarding\Company\Domain\CompanyId;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\GuidType;

final class CompanyIdType extends GuidType
{
    public const string NAME = 'company_id';

    #[\Override]
    public function convertToDatabaseValue(
        mixed $value,
        AbstractPlatform $platform,
    ): ?string {
        if ($value === null) {
            return null;
        }

        if (!$value instanceof CompanyId) {
            throw InvalidType::new(
                $value,
                self::NAME,
                [CompanyId::class, 'null'],
            );
        }

        return $value->value();
    }

    #[\Override]
    public function convertToPHPValue(
        mixed $value,
        AbstractPlatform $platform,
    ): ?CompanyId {
        if ($value === null || $value instanceof CompanyId) {
            return $value;
        }

        if (!is_string($value)) {
            throw InvalidType::new(
                $value,
                self::NAME,
                ['string', CompanyId::class, 'null'],
            );
        }

        return CompanyId::fromString($value);
    }
}
