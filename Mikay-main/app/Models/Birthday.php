<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\BirthdayFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Birthday extends Model
{
    /** @use HasFactory<BirthdayFactory> */
    use HasFactory;

    protected $fillable = ['name', 'birth_date', 'notes'];

    public function anniversary(int $year): CarbonImmutable
    {
        $birth = CarbonImmutable::parse($this->birth_date, 'Asia/Manila');
        if ($year <= $birth->year) {
            return $birth;
        }

        $month = $birth->setDate($year, $birth->month, 1);

        return $month->setDate($year, $birth->month, min($birth->day, $month->endOfMonth()->day));
    }

    public function nextBirthday(): CarbonImmutable
    {
        $today = CarbonImmutable::today('Asia/Manila');
        $birthday = $this->anniversary($today->year);

        return $birthday < $today ? $this->anniversary($today->year + 1) : $birthday;
    }

    public function reminder(): string
    {
        $days = (int) CarbonImmutable::today('Asia/Manila')->diffInDays($this->nextBirthday());

        return match ($days) {
            0 => 'Today',
            1 => 'Tomorrow',
            default => "In {$days} days",
        };
    }
}
