<?php

namespace App\Entity;

use App\Repository\MoodRepository;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MoodRepository::class)]
#[ORM\UniqueConstraint(name: 'unique_patient_day', columns: ['patient_id', 'day'])]
class Mood
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[Assert\NotNull(message: 'Veuillez renseigner une date')]
    #[Assert\LessThanOrEqual('today', message: 'Impossible de remplir une date future')]
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $day = null;

    #[Assert\NotNull(message: "Veuillez renseigner une valeur d'humeur")]
    #[Assert\Range(min: 1, max: 10, notInRangeMessage: "L'humeur doit être comprise entre {{ min }} et {{ max }}")]
    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $value = null;

    #[Assert\Length(max: 80, maxMessage: 'Le commentaire ne peut pas dépasser {{ limit }} caractères')]
    #[ORM\Column(length: 80, nullable: true)]
    private ?string $comment = null;

    #[ORM\ManyToOne(inversedBy: 'moods')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Patient $patient = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDay(): ?\DateTimeImmutable
    {
        return $this->day;
    }

    public function setDay(\DateTimeImmutable $day): static
    {
        $this->day = $day;

        return $this;
    }

    public function getValue(): ?int
    {
        return $this->value;
    }

    public function setValue(int $value): static
    {
        $this->value = $value;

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
