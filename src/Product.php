<?php
declare(strict_types=0);

abstract class Product
{
    // Task 1: Protected properties
    protected int $id;
    protected string $title;
    protected int $price;

    // Task 1: Constructor
    public function __construct(int $id, string $title, int $price)
    {
        $this->id = $id;
        $this->title = $title;
        $this->price = $price;
    }

    // Task 1: Getters
    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    // Abstract method (must be implemented in subclasses)
    abstract public function getTypeLabel(): string;
}
