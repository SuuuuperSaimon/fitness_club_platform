<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Domain;

enum CompanyStatusEnum: string
{
    case DRAFT = 'draft';
}
