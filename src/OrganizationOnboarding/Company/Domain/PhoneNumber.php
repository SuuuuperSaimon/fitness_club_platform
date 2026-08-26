<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Domain;

final readonly class PhoneNumber
{
    private const int MAX_LENGTH = 32;

    public function __construct(
        private string $phoneNumber,
    ) {
        $this->validate($this->phoneNumber);
    }

    private function validate(string $phoneNumber): void
    {
        $phoneNumber = trim($phoneNumber);
        $length = strlen($phoneNumber);

        if ($length === 0 || $length > self::MAX_LENGTH) {
            throw new \DomainException('Wrong phone number');
        }
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->phoneNumber;
    }
}
