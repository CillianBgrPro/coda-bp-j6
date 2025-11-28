<?php

class Category
{
    private ?int $id;
    private string $title;
    private string $description;
    private array $posts;

    public function __construct(
        string $title,
        string $description
    ) {
        $this->id = null;
        $this->title = $title;
        $this->description = $description;
        $this->posts = [];
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPosts(): array
    {
        return $this->posts;
    }

    // Setters
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setPosts(array $posts): void
    {
        $this->posts = $posts;
    }
    public function addPost(Post $post): void
    {
        foreach ($this->posts as $existingPost) {
            if ($existingPost === $post) {
                return;
            }
        }
        $this->posts[] = $post;
    }

    public function removePost(Post $post): void
    {
        foreach ($this->posts as $key => $existingPost) {
            if ($existingPost === $post) {
                unset($this->posts[$key]);
                $this->posts = array_values($this->posts);
                return;
            }
        }
    }
}