<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class YandexReviewsHtmlService
{
    const QUANTITY_YANDEX_REVIEWS_PER_PAGE = 50;
    private const YANDEX_BASE_URL = 'https://yandex.ru';
    private const  REVIEWS = '/reviews/';

    public function getReviewsPage(string $url, string $page): array
    {
        try {
            $response = Http::timeout(25)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept-Language' => 'ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])
            ->get($this->getYandexReviewsUrl($url, $page));

            if ($response->failed()) {
                throw new \Exception("по вашему адресу ничего не найдено");
            }

            $html = $response->body();

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new \Exception("адрес не корректный");
        }    

        $html = $response->body();

        $descriptionInMetaTag = $rating = $totalPages = $reviewsCount = null;

        if (preg_match('~<meta[^>]+name=["\']description["\'][^>]+content=["\']([^"\']+)["\']~iu', $html, $descriptionMatches)) {
            $descriptionInMetaTag = html_entity_decode($descriptionMatches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        if ($descriptionInMetaTag) {
            if (preg_match('/Рейтинг\s+([\d.,]+)/u', $descriptionInMetaTag, $ratingMatches)) {
                $rating = (float)str_replace(',', '.', $ratingMatches[1]);
            }
            if (preg_match('/(\d[\d\s]*)\s+отзыв/u', $descriptionInMetaTag, $reviewsCountMatches)) {
                $reviewsCount = (int)str_replace(' ', '', $reviewsCountMatches[1]);
            }
        }

        // Количество страниц
        if ($reviewsCount) {
            $totalPages = ceil($reviewsCount / self::QUANTITY_YANDEX_REVIEWS_PER_PAGE);
        }

        $rawReviews = $this->extractReviewsFromHtml($html);

        //  Нормализация
        $reviews = [];
        foreach ($rawReviews as $rawReview) {
            $updated = $rawReview['updatedTime'] ?? null;

            $dt = null;
            if ($updated) {
                try {
                    $dt = Carbon::parse($updated)->timezone(config('app.timezone', 'UTC'));
                } catch (\Throwable $e) {
                    $dt = null;
                }
            }

            $reviews[] = [
                'author'      => $rawReview['author']['name'] ?? null,
                'rating'      => $rawReview['rating'] ?? null,
                'text'        => $rawReview['text'] ?? null,
                'updatedTime' => $updated,
                'date'        => $dt ? $dt->format('d.m.Y') : null,
                'time'        => $dt ? $dt->format('H:i') : null,
            ];
        }

        return [
            'meta' => [
                'baseUrl'      => $this->getBaseUrlToLocalStorage($url, $page),
                'rating'       => $rating,
                'totalPages'   => $totalPages,
                'reviewsCount' => $reviewsCount,
            ],
            'reviews' => $reviews,
        ];
    }

    private function extractReviewsFromHtml(string $html): array
    {
        $extractJsonObject = function (string $s, int $startPos): ?string {
            $len = strlen($s);
            $depth = 0;
            $inStr = false;
            $esc = false;

            for ($i = $startPos; $i < $len; $i++) {
                $ch = $s[$i];

                if ($inStr) {
                    if ($esc) { $esc = false; continue; }
                    if ($ch === "\\") { $esc = true; continue; }
                    if ($ch === '"') { $inStr = false; }
                    continue;
                }

                if ($ch === '"') { $inStr = true; continue; }

                if ($ch === '{') { $depth++; }
                if ($ch === '}') {
                    $depth--;
                    if ($depth === 0) {
                        return substr($s, $startPos, $i - $startPos + 1);
                    }
                }
            }

            return null;
        };

        $pos = strpos($html, '"reviewResults":');
        if ($pos === false) {
            return [];
        }

        $objStart = strpos($html, '{', $pos);
        if ($objStart === false) {
            return [];
        }

        $jsonObj = $extractJsonObject($html, $objStart);
        if (!$jsonObj) {
            return [];
        }

        $decoded = json_decode($jsonObj, true);
        if (!is_array($decoded)) {
            return [];
        }

        $reviews = $decoded['reviews'] ?? null;
        if (!is_array($reviews)) {
            return [];
        }

        return $reviews;
    }

    private function getCleanPath(string $rawUrl): string
    {
        $path = parse_url($rawUrl, PHP_URL_PATH);
        return rtrim($path, '/');
    }

    private function getYandexReviewsUrl(string $rawUrl, string $page): string
    {
        if ($page === '1') {
            return self::YANDEX_BASE_URL . $this->getCleanPath($rawUrl) . self::REVIEWS . "?page=1";
        }
        return $rawUrl;
    }

    private function getBaseUrlToLocalStorage(string $rawUrl): string
    {
        $path = $this->getCleanPath($rawUrl);
        if (!str_contains($path, '/reviews')) {
            $path .= self::REVIEWS;
        }
        return self::YANDEX_BASE_URL . rtrim($path, '/') . '/';
    }
}
