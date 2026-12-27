<?php

namespace App\Console\Commands;

use App\Models\Review;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class SyncExternalReviews extends Command
{
    protected $signature = 'reviews:sync {--platform=all : all, tripadvisor, google, or facebook}';

    protected $description = 'Sync live ratings and verified reviews from TripAdvisor, Google Places, and Facebook Graph APIs';

    public function handle(): int
    {
        $platform = strtolower((string) $this->option('platform'));
        $profiles = Cache::get('wow_review_profiles', []);
        $syncedTotal = 0;

        if (in_array($platform, ['all', 'tripadvisor'], true)) {
            $syncedTotal += $this->syncTripAdvisor($profiles);
        }

        if (in_array($platform, ['all', 'google'], true)) {
            $syncedTotal += $this->syncGoogle($profiles);
        }

        if (in_array($platform, ['all', 'facebook'], true)) {
            $syncedTotal += $this->syncFacebook($profiles);
        }

        if (! empty($profiles)) {
            Cache::forever('wow_review_profiles', $profiles);
        }

        $this->info("Review sync completed. Upserted {$syncedTotal} review(s).");

        return self::SUCCESS;
    }

    private function syncTripAdvisor(array &$profiles): int
    {
        $apiKey = config('services.tripadvisor.api_key');
        $locationId = config('services.tripadvisor.location_id', '25043977');

        if (empty($apiKey)) {
            $this->warn('TripAdvisor skipped: set TRIPADVISOR_API_KEY in .env (location_id='.$locationId.').');

            return 0;
        }

        $count = 0;
        try {
            $details = Http::timeout(15)
                ->acceptJson()
                ->get("https://api.content.tripadvisor.com/api/v1/location/{$locationId}/details", [
                    'key' => $apiKey,
                    'language' => 'de',
                ]);

            if ($details->ok()) {
                $d = $details->json();
                if (! empty($d['rating'])) {
                    $profiles['tripadvisor']['score'] = str_replace('.', ',', number_format((float) $d['rating'], 1)).' ★';
                }
                if (! empty($d['num_reviews'])) {
                    $profiles['tripadvisor']['count'] = (int) $d['num_reviews'];
                }
            }

            $res = Http::timeout(15)
                ->acceptJson()
                ->get("https://api.content.tripadvisor.com/api/v1/location/{$locationId}/reviews", [
                    'key' => $apiKey,
                    'language' => 'de',
                ]);

            if ($res->ok()) {
                foreach ($res->json('data', []) as $item) {
                    $rating = (int) ($item['rating'] ?? 5);
                    $text = trim((string) ($item['text'] ?? ''));
                    if ($rating < 4 || $text === '') {
                        continue;
                    }
                    $author = trim((string) ($item['user']['username'] ?? 'TripAdvisor Guest'));
                    $title = trim((string) ($item['title'] ?? 'Wow Tour Hurghada'));
                    $this->upsertReview($author, 'TripAdvisor', $title, $text, $rating);
                    $count++;
                }
            }
        } catch (Throwable $e) {
            $this->error('TripAdvisor sync failed: '.$e->getMessage());
        }

        return $count;
    }

    private function syncGoogle(array &$profiles): int
    {
        $apiKey = config('services.google.places_api_key');
        $placeId = config('services.google.place_id');

        if (empty($apiKey) || empty($placeId)) {
            $this->warn('Google Places skipped: set GOOGLE_PLACES_API_KEY and GOOGLE_PLACE_ID in .env.');

            return 0;
        }

        $count = 0;
        try {
            $res = Http::timeout(15)
                ->withHeaders([
                    'X-Goog-Api-Key' => $apiKey,
                    'X-Goog-FieldMask' => 'rating,userRatingCount,reviews',
                ])
                ->get("https://places.googleapis.com/v1/places/{$placeId}", [
                    'languageCode' => 'de',
                ]);

            if ($res->ok()) {
                $d = $res->json();
                if (! empty($d['rating'])) {
                    $profiles['google']['score'] = str_replace('.', ',', number_format((float) $d['rating'], 1)).' ★';
                }
                if (! empty($d['userRatingCount'])) {
                    $profiles['google']['count'] = (int) $d['userRatingCount'];
                }

                foreach ($d['reviews'] ?? [] as $item) {
                    $rating = (int) ($item['rating'] ?? 5);
                    $text = trim((string) ($item['text']['text'] ?? ''));
                    if ($rating < 4 || $text === '') {
                        continue;
                    }
                    $author = trim((string) ($item['authorAttribution']['displayName'] ?? 'Google Guest'));
                    $this->upsertReview($author, 'Google', 'Wow Tour Hurghada', $text, $rating);
                    $count++;
                }
            }
        } catch (Throwable $e) {
            $this->error('Google Places sync failed: '.$e->getMessage());
        }

        return $count;
    }

    private function syncFacebook(array &$profiles): int
    {
        $pageId = config('services.facebook.page_id');
        $token = config('services.facebook.access_token');

        if (empty($pageId) || empty($token)) {
            $this->warn('Facebook skipped: set FACEBOOK_PAGE_ID and FACEBOOK_ACCESS_TOKEN in .env.');

            return 0;
        }

        $count = 0;
        try {
            $res = Http::timeout(15)
                ->get("https://graph.facebook.com/v21.0/{$pageId}", [
                    'fields' => 'rating_count,overall_star_rating,ratings.limit(20){reviewer,rating,recommendation_type,review_text}',
                    'access_token' => $token,
                ]);

            if ($res->ok()) {
                $d = $res->json();
                if (! empty($d['rating_count'])) {
                    $profiles['facebook']['count'] = (int) $d['rating_count'];
                }

                foreach ($d['ratings']['data'] ?? [] as $item) {
                    $recommended = ($item['recommendation_type'] ?? 'positive') === 'positive';
                    $text = trim((string) ($item['review_text'] ?? ''));
                    if (! $recommended || $text === '') {
                        continue;
                    }
                    $author = trim((string) ($item['reviewer']['name'] ?? 'Facebook Guest'));
                    $this->upsertReview($author, 'Facebook', 'Wow Tour Hurghada', $text, 5);
                    $count++;
                }
            }
        } catch (Throwable $e) {
            $this->error('Facebook sync failed: '.$e->getMessage());
        }

        return $count;
    }

    private function upsertReview(string $author, string $platform, string $tourTitle, string $quoteText, int $rating): void
    {
        Review::query()->updateOrCreate(
            [
                'author' => mb_substr($author, 0, 120),
                'platform' => $platform,
            ],
            [
                'origin' => [
                    'de' => "Verifizierte Bewertung · {$platform}",
                    'en' => "Verified Review · {$platform}",
                    'fr' => "Avis vérifié · {$platform}",
                ],
                'tour_name' => [
                    'de' => $tourTitle,
                    'en' => $tourTitle,
                    'fr' => $tourTitle,
                ],
                'quote' => [
                    'de' => $quoteText,
                    'en' => $quoteText,
                    'fr' => $quoteText,
                ],
                'rating' => max(1, min(5, $rating)),
                'is_published' => true,
            ]
        );
    }
}
