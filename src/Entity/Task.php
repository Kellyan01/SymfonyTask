<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $name_task = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content_task = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_task = null;

    #[ORM\ManyToOne(inversedBy: 'id_task')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $id_user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cat $id_cat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameTask(): ?string
    {
        return $this->name_task;
    }

    public function setNameTask(string $name_task): static
    {
        $this->name_task = $name_task;

        return $this;
    }

    public function getContentTask(): ?string
    {
        return $this->content_task;
    }

    public function setContentTask(string $content_task): static
    {
        $this->content_task = $content_task;

        return $this;
    }

    public function getDateTask(): ?\DateTime
    {
        return $this->date_task;
    }

    public function setDateTask(\DateTime $date_task): static
    {
        $this->date_task = $date_task;

        return $this;
    }

    public function getIdUser(): ?User
    {
        return $this->id_user;
    }

    public function setIdUser(?User $id_user): static
    {
        $this->id_user = $id_user;

        return $this;
    }

    public function getIdCat(): ?Cat
    {
        return $this->id_cat;
    }

    public function setIdCat(?Cat $id_cat): static
    {
        $this->id_cat = $id_cat;

        return $this;
    }

}
