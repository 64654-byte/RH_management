<?php

namespace App\Entity;

use App\Entity\EmployeeProfile;
use App\Entity\TrainingEnrollment;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\Index(columns: ['email'], name: 'idx_user_email')]
#[ORM\Index(columns: ['name'], name: 'idx_user_name')]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cet email.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    /** @var list<string> */
    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /** @var Collection<int, LeaveRequest> */
    #[ORM\OneToMany(targetEntity: LeaveRequest::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $leaveRequests;

    /** @var Collection<int, PermissionRequest> */
    #[ORM\OneToMany(targetEntity: PermissionRequest::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $permissionRequests;

    #[ORM\OneToOne(mappedBy: 'user', targetEntity: EmployeeProfile::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private ?EmployeeProfile $employeeProfile = null;

    /** @var Collection<int, TrainingEnrollment> */
    #[ORM\OneToMany(targetEntity: TrainingEnrollment::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $trainingEnrollments;

    public function __construct()
    {
        $this->leaveRequests = new ArrayCollection();
        $this->permissionRequests = new ArrayCollection();
        $this->trainingEnrollments = new ArrayCollection();
        $this->employeeProfile = null;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /** @return list<string> */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    /** @param list<string> $roles */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // Clear temporary sensitive data if any
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    /** @return Collection<int, LeaveRequest> */
    public function getLeaveRequests(): Collection
    {
        return $this->leaveRequests;
    }

    public function addLeaveRequest(LeaveRequest $leaveRequest): static
    {
        if (!$this->leaveRequests->contains($leaveRequest)) {
            $this->leaveRequests->add($leaveRequest);
            $leaveRequest->setUser($this);
        }
        return $this;
    }

    public function removeLeaveRequest(LeaveRequest $leaveRequest): static
    {
        if ($this->leaveRequests->removeElement($leaveRequest)) {
            if ($leaveRequest->getUser() === $this) {
                $leaveRequest->setUser(null);
            }
        }
        return $this;
    }

    /** @return Collection<int, PermissionRequest> */
    public function getPermissionRequests(): Collection
    {
        return $this->permissionRequests;
    }

    public function addPermissionRequest(PermissionRequest $permissionRequest): static
    {
        if (!$this->permissionRequests->contains($permissionRequest)) {
            $this->permissionRequests->add($permissionRequest);
            $permissionRequest->setUser($this);
        }
        return $this;
    }

    public function removePermissionRequest(PermissionRequest $permissionRequest): static
    {
        if ($this->permissionRequests->removeElement($permissionRequest)) {
            if ($permissionRequest->getUser() === $this) {
                $permissionRequest->setUser(null);
            }
        }
        return $this;
    }

    public function getEmployeeProfile(): ?EmployeeProfile
    {
        return $this->employeeProfile;
    }

    public function setEmployeeProfile(EmployeeProfile $employeeProfile): static
    {
        $this->employeeProfile = $employeeProfile;
        return $this;
    }

    /** @return Collection<int, TrainingEnrollment> */
    public function getTrainingEnrollments(): Collection
    {
        return $this->trainingEnrollments;
    }

    public function addTrainingEnrollment(TrainingEnrollment $trainingEnrollment): static
    {
        if (!$this->trainingEnrollments->contains($trainingEnrollment)) {
            $this->trainingEnrollments->add($trainingEnrollment);
            $trainingEnrollment->setUser($this);
        }
        return $this;
    }

    public function removeTrainingEnrollment(TrainingEnrollment $trainingEnrollment): static
    {
        if ($this->trainingEnrollments->removeElement($trainingEnrollment)) {
            if ($trainingEnrollment->getUser() === $this) {
                $trainingEnrollment->setUser(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->name ?? $this->email ?? '';
    }
}
