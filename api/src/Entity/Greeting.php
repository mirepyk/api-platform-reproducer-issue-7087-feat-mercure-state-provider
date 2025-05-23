<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Serializer\Annotation\Groups;
use App\State\GreetingStateProvider;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;

/**
 * This is a dummy entity. Remove it!
 */
#[ApiResource(

    operations: [
        new Get(provider: GreetingStateProvider::class),
        new Post(),
        new Put(),
        new Delete(),
    ],
    mercure: true
)]
#[ORM\Entity]
class Greeting
{
    /**
     * The entity ID
     */
    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    #[ORM\GeneratedValue(strategy: 'SEQUENCE')]
    private ?int $id = null;

    /**
     * A nice person
     */
    #[ORM\Column]
    #[Assert\NotBlank]
    public string $name = '';

    /**
     * Computed property - added by state provider
     */
    #[Groups(['greeting:read'])]
    public ?string $providerComputedField = "provider was not called - default value not replaced by provider";

    public function getId(): ?int
    {
        return $this->id;
    }
}
