<?php

namespace App\Enums;

enum TenderStatus: int
{
    case OPEN = 0;
    case CLOSE = 1;
    case CANCEL = 2;

    public function getDescription(): string
    {
        return match ($this) {
            self::OPEN => "Открыто",
            self::CLOSE => "Закрыто",
            self::CANCEL => "Отменено"
        };
    }

    public static function parseFromString(string $value): self
    {
        return match ($value) {
            'Открыто' => self::OPEN,
            'Закрыто' => self::CLOSE,
            'Отменено' => self::CANCEL,
            default => throw new \InvalidArgumentException("Неизвестный статус: {$value}"),
        };
    }
}
