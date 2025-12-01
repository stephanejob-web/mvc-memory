<?php

namespace App\Classes;


class Card
{
    private string $id;
    private string $value;

    public function __construct(string $id, string $value){
        $this->id = $id;
        $this->value = $value;
    }

    public function getId(): string{
        return $this->id;
    }

    public function getValue(): string{
        return $this->value;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'value' => $this->value
        ];
    }
}
