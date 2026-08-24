<?php

namespace App\Entity;

use App\Repository\TrainingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrainingRepository::class)]
#[ORM\Table(name: 'training')]
#[ORM\Index(columns: ['status'], name: 'idx_training_status')]
#[ORM\Index(columns: ['start_date'], name: 'idx_training_start_date')]
#[ORM\Index(columns: ['created_at'], name: 'idx_training_created')]
class Training
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $durationHours = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $trainerName = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(length: 50)]
    private ?string $status = 'draft';

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTime();
    }

    /** @var Collection<int, TrainingEnrollment> */
    #[ORM\OneToMany(targetEntity: TrainingEnrollment::class, mappedBy: 'training', orphanRemoval: true)]
    private Collection $trainingEnrollments;

    public function __construct()
    {
        $this->trainingEnrollments = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getDurationHours(): ?int
    {
        return $this->durationHours;
    }

    public function setDurationHours(int $durationHours): static
    {
        $this->durationHours = $durationHours;
        return $this;
    }

    public function getTrainerName(): ?string
    {
        return $this->trainerName;
    }

    public function setTrainerName(?string $trainerName): static
    {
        $this->trainerName = $trainerName;
        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Brouillon',
            'published' => 'Publié',
            'archived' => 'Archivé',
            default => $this->status ?? '',
        };
    }

    public function getDurationLabel(): string
    {
        $hours = $this->durationHours ?? 0;
        if ($hours >= 24) {
            $days = intdiv($hours, 24);
            $remainingHours = $hours % 24;
            return $remainingHours > 0 ? "{$days}j {$remainingHours}h" : "{$days}j";
        }
        return "{$hours}h";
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
            $trainingEnrollment->setTraining($this);
        }
        return $this;
    }

    public function removeTrainingEnrollment(TrainingEnrollment $trainingEnrollment): static
    {
        if ($this->trainingEnrollments->removeElement($trainingEnrollment)) {
            if ($trainingEnrollment->getTraining() === $this) {
                $trainingEnrollment->setTraining(null);
            }
        }
        return $this;
    }
}
