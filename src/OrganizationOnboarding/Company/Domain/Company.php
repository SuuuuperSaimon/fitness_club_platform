<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Domain;

use App\OrganizationOnboarding\Company\Domain\Event\CompanyCreatedEvent;
use App\Shared\Domain\AggregateRoot;

final class Company extends AggregateRoot
{
    private function __construct(
        private CompanyId $id,
        private Name $name,
        private OwnerId $ownerId,
        private Email $email,
        private PhoneNumber $phoneNumber,
        private CompanyStatusEnum $status,
    ) {
    }

    public function id(): CompanyId
    {
        return $this->id;
    }

    public function name(): Name
    {
        return $this->name;
    }

    public function ownerId(): OwnerId
    {
        return $this->ownerId;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function companyStatus(): CompanyStatusEnum
    {
        return $this->status;
    }

    public function phoneNumber(): PhoneNumber
    {
        return $this->phoneNumber;
    }

    public static function create(
        Name $name,
        OwnerId $ownerId,
        Email $email,
        PhoneNumber $phoneNumber
    ): self {
        $company = new self(
            CompanyId::generate(),
            $name,
            $ownerId,
            $email,
            $phoneNumber,
            CompanyStatusEnum::DRAFT
        );

        $company->raise(new CompanyCreatedEvent(
            $company->id(),
            $company->ownerId(),
            $company->name(),
            $company->email(),
            $company->phoneNumber(),
            $company->companyStatus()
        ));

        return $company;
    }
}
