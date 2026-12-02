<?php

namespace App\Entity;

use App\Repository\TreatmentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TreatmentRepository::class)]
class Treatment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'Veuillez renseigner la date de début')]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Veuillez renseigner le nom du médicament')]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: 'Le nom du médicament doit faire au moins {{ limit }} caractères',
        maxMessage: 'Le nom du médicament ne peut pas dépasser {{ limit }} caractères',
    )]
    private ?string $medication = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Veuillez renseigner le moment de prise')]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: 'Le moment de prise doit faire au moins {{ limit }} caractères',
        maxMessage: 'Le moment de prise ne peut pas dépasser {{ limit }} caractères',
    )]
    private ?string $intakeTime = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le commentaire ne peut pas dépasser {{ limit }} caractères',
    )]
    private ?string $comment = null;

    #[ORM\ManyToOne(inversedBy: 'treatments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Patient $patient = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartDate(): ?\DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeImmutable $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getMedication(): ?string
    {
        return $this->medication;
    }

    public function setMedication(string $medication): static
    {
        $this->medication = $medication;

        return $this;
    }

    public function getIntakeTime(): ?string
    {
        return $this->intakeTime;
    }

    public function setIntakeTime(string $intakeTime): static
    {
        $this->intakeTime = $intakeTime;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }
}
