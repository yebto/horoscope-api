<?php

namespace Yebto\HoroscopeAPI;

use Yebto\ApiClient\YebtoClient;

class HoroscopeAPI extends YebtoClient
{
    protected function module(): string
    {
        return 'horoscope';
    }

    protected function defaults(): array
    {
        return [
            'base_url' => 'https://api.yeb.to/v1',
            'key'      => null,
            'curl'     => [
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERAGENT      => 'yebto-horoscope-api-php',
            ],
        ];
    }

    /**
     * Get a zodiac sign profile
     */
    public function zodiacProfile(string $sign, array $extra = []): array
    {
        return $this->post('zodiac-profile', array_merge(compact('sign'), $extra));
    }

    /**
     * Get a daily horoscope reading
     */
    public function dailyHoroscope(string $sign, array $extra = []): array
    {
        return $this->post('daily-horoscope', array_merge(compact('sign'), $extra));
    }

    /**
     * Get a weekly horoscope reading
     */
    public function weeklyHoroscope(string $sign, array $extra = []): array
    {
        return $this->post('weekly-horoscope', array_merge(compact('sign'), $extra));
    }

    /**
     * Get a monthly horoscope reading
     */
    public function monthlyHoroscope(string $sign, array $extra = []): array
    {
        return $this->post('monthly-horoscope', array_merge(compact('sign'), $extra));
    }

    /**
     * Get a yearly horoscope reading
     */
    public function yearlyHoroscope(string $sign, array $extra = []): array
    {
        return $this->post('yearly-horoscope', array_merge(compact('sign'), $extra));
    }

    /**
     * Check zodiac compatibility between two signs
     */
    public function compatibility(string $sign1, string $sign2, array $extra = []): array
    {
        return $this->post('compatibility', array_merge(compact('sign1', 'sign2'), $extra));
    }

    /**
     * Get a tarot card reading
     */
    public function tarotReading(array $extra = []): array
    {
        return $this->post('tarot-reading', $extra);
    }

    /**
     * Get Chinese zodiac sign for a year
     */
    public function chineseZodiac(int $year, array $extra = []): array
    {
        return $this->post('chinese-zodiac', array_merge(compact('year'), $extra));
    }

    /**
     * Get Chinese zodiac year forecast
     */
    public function chineseYearForecast(int $year, array $extra = []): array
    {
        return $this->post('chinese-year-forecast', array_merge(compact('year'), $extra));
    }

    /**
     * Get a moon phase report
     */
    public function moonPhaseReport(array $extra = []): array
    {
        return $this->post('moon-phase-report', $extra);
    }

    /**
     * Calculate biorhythm cycles
     */
    public function biorhythm(string $birth_date, array $extra = []): array
    {
        return $this->post('biorhythm', array_merge(compact('birth_date'), $extra));
    }
}
