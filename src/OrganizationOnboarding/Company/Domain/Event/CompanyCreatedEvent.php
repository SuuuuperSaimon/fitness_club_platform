<?php

namespace App\OrganizationOnboarding\Company\Domain\Event;

use App\OrganizationOnboarding\Company\Domain\CompanyId;
use App\OrganizationOnboarding\Company\Domain\CompanyStatusEnum;
use App\OrganizationOnboarding\Company\Domain\Email;
use App\OrganizationOnboarding\Company\Domain\Name;
use App\OrganizationOnboarding\Company\Domain\OwnerId;
use App\OrganizationOnboarding\Company\Domain\PhoneNumber;
use App\Shared\Domain\Event\DomainEvent;

final class CompanyCreatedEvent implements DomainEvent
{
    public function __construct(
        private CompanyId $id,
        private OwnerId $ownerId,
        private Name $name,
        private Email $email,
        private PhoneNumber $phoneNumber,
        private CompanyStatusEnum $status
    ) {
    }

    public function id(): CompanyId
    {
        return $this->id;
    }
}
