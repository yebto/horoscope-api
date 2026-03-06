<?php

namespace Yebto\HoroscopeAPI\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array zodiacProfile(string $sign, array $extra = [])
 * @method static array dailyHoroscope(string $sign, array $extra = [])
 * @method static array weeklyHoroscope(string $sign, array $extra = [])
 * @method static array monthlyHoroscope(string $sign, array $extra = [])
 * @method static array yearlyHoroscope(string $sign, array $extra = [])
 * @method static array compatibility(string $sign1, string $sign2, array $extra = [])
 * @method static array tarotReading(array $extra = [])
 * @method static array chineseZodiac(int $year, array $extra = [])
 * @method static array chineseYearForecast(int $year, array $extra = [])
 * @method static array moonPhaseReport(array $extra = [])
 * @method static array biorhythm(string $birth_date, array $extra = [])
 */
class HoroscopeAPI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'yebto-horoscope';
    }
}
