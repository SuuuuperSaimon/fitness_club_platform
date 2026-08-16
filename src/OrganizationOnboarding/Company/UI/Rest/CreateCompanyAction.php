<?php

namespace App\OrganizationOnboarding\Company\UI\Rest;

use App\OrganizationOnboarding\Company\Application\Create\CreateCompanyCommand;
use App\OrganizationOnboarding\Company\Application\Create\CreateCompanyCommandHandler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/organization-onboarding/company', name: 'organization_onboarding_company_create', methods: ['POST'])]
final readonly class CreateCompanyAction
{
    public function __construct(
        private CreateCompanyCommandHandler $createCompanyHandler,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->request->all();

        $command = new CreateCompanyCommand(
            $data['name'],
            $data['ownerId'],
            $data['email'],
            $data['phoneNumber']
        );

        $result = $this->createCompanyHandler->handleCompany($command);

        return new JsonResponse([
            'companyId' => $result->companyId(),
        ], Response::HTTP_OK);
    }
}
