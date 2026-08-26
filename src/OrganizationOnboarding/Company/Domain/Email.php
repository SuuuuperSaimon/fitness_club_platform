<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Domain;

use PharIo\Manifest\InvalidEmailException;

final readonly class Email
{
    public function __construct(
        private string $email,
    ) {
        $this->validate($this->email);
    }

    private function validate(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidEmailException();
        }
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->email;
    }
}
