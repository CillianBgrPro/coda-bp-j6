<?php

class Post
{
    private ?int $id;
    private string $title;
    private string $excerpt;
    private string $content;
    private User $author;
    private DateTime $createdAt;
    private array $categories;

    public function __construct(
        string $title,
        string $excerpt,
        string $content,
        User $author,
        DateTime $createdAt
    ) {
        $this->id = null;
        $this->title = $title;
        $this->excerpt = $excerpt;
        $this->content = $content;
        $this->author = $author;
        $this->createdAt = $createdAt;
        $this->categories = [];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getExcerpt(): string
    {
        return $this->excerpt;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setExcerpt(string $excerpt): void
    {
        $this->excerpt = $excerpt;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function setAuthor(User $author): void
    {
        $this->author = $author;
    }

    public function setCreatedAt(DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setCategories(array $categories): void
    {
        $this->categories = $categories;
    }

    public function addCategory(Category $category): void
    {
        foreach ($this->categories as $existingCategory) {
            if ($existingCategory === $category) {
                return;
            }
        }
        $this->categories[] = $category;
    }

    public function removeCategory(Category $category): void
    {
        foreach ($this->categories as $key => $existingCategory) {
            if ($existingCategory === $category) {
                unset($this->categories[$key]);
                $this->categories = array_values($this->categories);
                return;
            }
        }
    }
}