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

    public function optionCode(): ?string
    {
        return match ($this) {
            self::Add => 'A',
            self::Delete => 'D',
            self::ChangeQty => 'C',
            self::Discontinue => 'DC',
            self::Reactive => 'R',
            self::None => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::None => 'Tidak Ada',
            self::Add => 'A — Tambah Item',
            self::Delete => 'D — Hapus Item',
            self::ChangeQty => 'C — Ubah Qty',
            self::Discontinue => 'DC — Discontinue',
            self::Reactive => 'R — Reaktif',
        };
    }
}
