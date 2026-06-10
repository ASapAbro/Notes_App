<?php

namespace App\Entity;

use App\Repository\NoteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: NoteRepository::class)]
class Note
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire')]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le contenu est obligatoire')]
    private ?string $content = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'notes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $author = null;

    #[ORM\Column]
    private bool $isPublic = true;

    #[ORM\Column(length: 4, nullable: true)]
    #[Assert\Regex(
        pattern: '/^[A-Za-z]{2}\d{2}$/',
        message: 'Le mot de passe doit être composé de 2 lettres et 2 chiffres (ex: AA00)'
    )]
    private ?string $notePassword = null;

    #[Assert\Callback]
    public function validateNotePassword(ExecutionContextInterface $context): void
    {
        if (!$this->isPublic && empty($this->notePassword)) {
            $context->buildViolation('Un mot de passe est obligatoire pour une note privée.')
                ->atPath('notePassword')
                ->addViolation();
        }
    }

    /** @var Collection<int, Note> */
    #[ORM\ManyToMany(targetEntity: self::class)]
    #[ORM\JoinTable(name: 'note_linked_notes')]
    private Collection $linkedNotes;

    public function __construct()
    {
        $this->linkedNotes = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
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

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getAuthor(): ?User
    {
        return $this->author;
    }

    public function setAuthor(?User $author): static
    {
        $this->author = $author;
        return $this;
    }

    public function isPublic(): bool
    {
        return $this->isPublic;
    }

    public function setIsPublic(bool $isPublic): static
    {
        $this->isPublic = $isPublic;
        return $this;
    }

    public function getNotePassword(): ?string
    {
        return $this->notePassword;
    }

    public function setNotePassword(?string $notePassword): static
    {
        $this->notePassword = $notePassword;
        return $this;
    }

    /** @return Collection<int, Note> */
    public function getLinkedNotes(): Collection
    {
        return $this->linkedNotes;
    }

    public function addLinkedNote(Note $note): static
    {
        if (!$this->linkedNotes->contains($note)) {
            $this->linkedNotes->add($note);
        }
        return $this;
    }

    public function removeLinkedNote(Note $note): static
    {
        $this->linkedNotes->removeElement($note);
        return $this;
    }
}
