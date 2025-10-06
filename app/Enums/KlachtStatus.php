<?php

namespace App\Enums;

enum KlachtStatus: string
{
    case OPEN = 'open';
    case IN_BEHANDELING = 'in_behandeling';
    case GESLOTEN = 'gesloten';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match($this) {
            self::OPEN => 'Open',
            self::IN_BEHANDELING => 'In behandeling',
            self::GESLOTEN => 'Gesloten',
        };
    }

    /**
     * Get all status values as an array.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::OPEN->value => self::OPEN->label(),
            self::IN_BEHANDELING->value => self::IN_BEHANDELING->label(),
            self::GESLOTEN->value => self::GESLOTEN->label(),
        ];
    }

    /**
     * Get all status values.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
