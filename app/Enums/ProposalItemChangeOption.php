<?php

namespace App\Enums;

enum ProposalItemChangeOption: string
{
    case None = 'NONE';
    case Add = 'ADD';
    case Delete = 'DELETE';
    case ChangeQty = 'CHANGE_QTY';
    case Discontinue = 'DISCONTINUE';
    case Reactive = 'REACTIVE';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
