<?php

declare(strict_types=1);

namespace App\Model;

use App\Helpers\Time;

class Post
{
    use Time;
    private string $title;
    private string $content;
    private string $createdAt;
    private string $updatedAt;

    public function __construct(string $title, string $content)
    {
        $this->title = $title;
        $this->content = $content;
        $this->createdAt = $this->getCurrentTimestamp();
        $this->updatedAt = $this->getCurrentTimestamp();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function create(): array
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
