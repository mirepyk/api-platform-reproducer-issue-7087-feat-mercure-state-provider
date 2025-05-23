<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\Greeting;
use Doctrine\ORM\EntityManagerInterface;

class GreetingStateProvider implements ProviderInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $repository = $this->entityManager->getRepository(Greeting::class);

        if (isset($uriVariables['id'])) {
            $greeting = $repository->find($uriVariables['id']);

            if ($greeting) {
                // Add extra computed data that should be included in Mercure updates
                $greeting->providerComputedField = "state provider was called !";

                return $greeting;
            }
        }

        return null;
    }
}
