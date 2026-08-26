<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Domain;

final readonly class Name
{
    private const int MAX_LENGTH = 255;

    public function __construct(
        private string $name,
    ) {
        $this->validate($name);
    }

    private function validate(string $name): void
    {
        $length = mb_strlen($name, 'UTF-8');
        if ($length === 0 || $length > self::MAX_LENGTH) {
            throw new \DomainException(
                'Company name must contain between 1 and 255 characters.',
            );
        }
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->name;
    }
}
