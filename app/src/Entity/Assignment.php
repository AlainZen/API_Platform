<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity]
#[ApiResource]
class Assignment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['assignment:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['assignment:read', 'assignment:write'])]
    private ?string $title = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['assignment:read', 'assignment:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['assignment:read', 'assignment:write'])]
    private ?\DateTimeInterface $deadline = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['assignment:read', 'assignment:write'])]
    private ?string $guidelines = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'assignments')]
    private ?User $teacher = null;

    #[ORM\OneToOne(targetEntity: EvaluationTemplate::class)]
    private ?EvaluationTemplate $evaluationTemplate = null;

    #[ORM\ManyToOne(targetEntity: Media::class)]
    private ?Media $media = null;

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): self { $this->title = $title; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): self { $this->description = $description; return $this; }

    public function getDeadline(): ?\DateTimeInterface { return $this->deadline; }
    public function setDeadline(\DateTimeInterface $deadline): self { $this->deadline = $deadline; return $this; }

    public function getGuidelines(): ?string { return $this->guidelines; }
    public function setGuidelines(?string $guidelines): self { $this->guidelines = $guidelines; return $this; }

    public function getTeacher(): ?User { return $this->teacher; }
    public function setTeacher(?User $teacher): self { $this->teacher = $teacher; return $this; }

    public function getEvaluationTemplate(): ?EvaluationTemplate { return $this->evaluationTemplate; }
    public function setEvaluationTemplate(?EvaluationTemplate $evaluationTemplate): self { $this->evaluationTemplate = $evaluationTemplate; return $this; }

    public function getMedia(): ?Media { return $this->media; }
    public function setMedia(?Media $media): self { $this->media = $media; return $this; }
}
