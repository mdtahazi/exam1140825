<?php

class Book extends Product implements Sellable
{
    public function getTypeLabel(): string
    {
        return "Book";
    }

    public function getFinalPrice(): int
    {
        // مثلاً قیمت همان price است
        return $this->price;
    }
}
