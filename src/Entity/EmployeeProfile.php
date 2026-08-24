<?php

namespace App\Entity;

use App\Repository\EmployeeProfileRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeProfileRepository::class)]
#[ORM\UniqueConstraint(name: 'unique_user', fields: ['user_id'])]
class EmployeeProfile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'employeeProfile', targetEntity: User::class, cascade: ['persist', 'remove'], fetch: 'LAZY')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $hireDate = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $department = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $position = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $contractType = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private array $documents = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;
        return $this;
    }

    public function getHireDate(): ?\DateTimeInterface
    {
        return $this->hireDate;
    }

    public function setHireDate(?\DateTimeInterface $hireDate): static
    {
        $this->hireDate = $hireDate;
        return $this;
    }

    public function getDepartment(): ?string
    {
        return $this->department;
    }

    public function setDepartment(?string $department): static
    {
        $this->department = $department;
        return $this;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function setPosition(?string $position): static
    {
        $this->position = $position;
        return $this;
    }

    public function getContractType(): ?string
    {
        return $this->contractType;
    }

    public function setContractType(?string $contractType): static
    {
        $this->contractType = $contractType;
        return $this;
    }

    public function getDocuments(): array
    {
        return $this->documents;
    }

    public function setDocuments(array $documents): static
    {
        $this->documents = $documents;
        return $this;
    }

    public function addDocument(string $documentPath): static
    {
        $this->documents[] = $documentPath;
        return $this;
    }

    public function removeDocument(string $documentPath): static
    {
        $key = array_search($documentPath, $this->documents);
        if ($key !== false) {
            unset($this->documents[$key]);
        }
        return $this;
    }

    public function getContractTypeLabel(): string
    {
        return match ($this->contractType) {
            'CDI' => 'CDI (Contrat à durée indéterminée)',
            'CDD' => 'CDD (Contrat à durée déterminée)',
            'CIVP' => 'CIVP (Contrat intermittence de vacances et de prêts)',
            'stage' => 'Stage',
            'alternance' => 'Alternance',
            default => $this->contractType ?? '',
        };
    }
}
