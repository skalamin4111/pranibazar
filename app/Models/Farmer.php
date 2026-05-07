<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    public const UNION_OPTIONS = [
        1 => 'ধামালিয়া ইউনিয়ন',
        2 => 'রঘুনাথপুর ইউনিয়ন',
        3 => 'রুদাঘরা ইউনিয়ন',
        4 => 'খর্ণিয়া ইউনিয়ন',
        5 => 'আটলিয়া ইউনিয়ন',
        6 => 'মাগুরাঘোনা ইউনিয়ন',
        7 => 'শোভনা ইউনিয়ন',
        8 => 'শরাফপুর ইউনিয়ন',
        9 => 'সাহস ইউনিয়ন',
        10 => 'ভান্ডারপাড়া ইউনিয়ন',
        11 => 'ডুমুরিয়া ইউনিয়ন',
        12 => 'রংপুর ইউনিয়ন',
        13 => 'গুটুদিয়া ইউনিয়ন',
        14 => 'মাগুরখালী ইউনিয়ন',
    ];

    public const TRANSPORT_OPTIONS = [
        'paka_rastar_pase' => 'পাকা রাস্তার পাশে',
        'eter_rastar_pase' => 'ইটের রাস্তার পাশে',
    ];

    protected $fillable = [
        'unique_id',
        'name',
        'fathers_name',
        'mothers_name',
        'date_of_birth',
        'address',
        'mobile_number',
        'emergency_contact_number',
        'union_number',
        'ward_number',
        'transport_facility',
        'transport_distance_feet',
        'qurbani_animal_raising_years',
        'serial_number',
        'added_by',
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function animals()
    {
        return $this->hasMany(Animal::class);
    }

    public static function unionOptions(): array
    {
        return self::UNION_OPTIONS;
    }

    public static function transportOptions(): array
    {
        return self::TRANSPORT_OPTIONS;
    }

    public function getTransportDisplayAttribute(): ?string
    {
        $parts = [];

        if ($this->transport_facility) {
            $parts[] = self::TRANSPORT_OPTIONS[$this->transport_facility] ?? $this->transport_facility;
        }

        if ($this->transport_distance_feet) {
            $parts[] = 'main rasta theke ' . number_format((float) $this->transport_distance_feet) . ' feet';
        }

        return $parts ? implode(', ', $parts) : null;
    }

    public static function formatUnionNumber($number): string
    {
        return strtr(str_pad((string) $number, 2, '0', STR_PAD_LEFT), [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯',
        ]);
    }

    public function getUnionDisplayAttribute(): string
    {
        $number = (int) $this->union_number;
        $name = self::UNION_OPTIONS[$number] ?? 'Unknown Union';

        return self::formatUnionNumber($number) . ' - ' . $name;
    }
}
