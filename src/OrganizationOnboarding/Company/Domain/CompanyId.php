<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Domain;

use Ramsey\Uuid\Uuid;

final readonly class CompanyId
{
    private function __construct(
        private string $id
    ) {
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->id;
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid7()->toString());
    }

    public static function fromString(string $value): self
    {
        return new self(Uuid::fromString($value)->toString());
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->value();
    }
}
