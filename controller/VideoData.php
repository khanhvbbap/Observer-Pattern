<?php
require_once __DIR__ . '/../service/Base/Subject.php';

class VideoData extends Subject
{
    private string $title = '';
    private string $description = '';
    private string $name = '';

    public function setTitle(string $title): void
    {
        $this->title = $title;
        $this->notify();
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
        $this->notify();
    }

    public function setName(string $name): void
    {
        $this->name = $name;
        $this->notify();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
