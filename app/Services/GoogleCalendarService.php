<?php

namespace App\Services;

use App\Models\User;
use App\Models\GoogleAuthToken;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event as Google_Service_Calendar_Event;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GoogleCalendarService
{
    /**
     * Get a fully authenticated Google API client.
     * Handles token retrieval, checking for expiration, and refreshing if needed.
     */
    private function getAuthenticatedClient(User $user): Client
    {
        $tokenRecord = GoogleAuthToken::where('user_id', $user->id)
            ->where('service', 'google_calendar')
            ->first();

        if (!$tokenRecord) {
            throw new \Exception('Google Calendar account is not connected.');
        }

        $tokenData = $tokenRecord->token_data;
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setAccessToken($tokenData);

        if ($client->isAccessTokenExpired()) {
            if (empty($tokenData['refresh_token'])) {
                throw new \Exception('Refresh token not found. Please re-authorize.');
            }
            $newTokens = $client->fetchAccessTokenWithRefreshToken($tokenData['refresh_token']);
            $updatedTokenData = array_merge($tokenData, $newTokens);
            $client->setAccessToken($updatedTokenData);
            $tokenRecord->update(['token_data' => $updatedTokenData]);
        }
        return $client;
    }

    /**
     * Save the initial token data for the user.
     */
    public function saveTokenForUser(User $user, array $tokenData): void
    {
        GoogleAuthToken::updateOrCreate(
            ['user_id' => $user->id, 'service' => 'google_calendar'],
            ['token_data' => $tokenData]
        );
    }

    /**
     * Create a recurring reminder event in the user's primary calendar.
     *
     * @param User $user
     * @param string $startDate Y-m-d format
     * @param string $endDate Y-m-d format
     */
    public function createEvent(User $user, string $startDate, string $endDate): void
    {
        try {
            $client = $this->getAuthenticatedClient($user);
            $service = new Calendar($client);

            // Format the end date for the RRULE. Google expects it in YYYYMMDD format.
            // We add one day to the user's selected end date to ensure it's inclusive.
            $endDateFormatted = Carbon::parse($endDate)->addDay()->format('Ymd');

            $rrule = "RRULE:FREQ=DAILY;UNTIL=" . $endDateFormatted . "T000000Z";

            $event = new Google_Service_Calendar_Event([
                'summary' => 'Pengingat Latihan GerakIn',
                'description' => 'Mulai harimu dengan latihan pagi!',
                'start' => [
                    'dateTime' => Carbon::parse($startDate)->format('Y-m-d') . 'T07:00:00',
                    'timeZone' => 'Asia/Jakarta',
                ],
                'end' => [
                    'dateTime' => Carbon::parse($startDate)->format('Y-m-d') . 'T07:30:00',
                    'timeZone' => 'Asia/Jakarta',
                ],
                'recurrence' => [
                    $rrule
                ],
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'popup', 'minutes' => 10],
                        ['method' => 'email', 'minutes' => 30]
                    ],
                ],
            ]);

            $service->events->insert('primary', $event);

        } catch (\Throwable $e) {
            Log::error('Google Calendar API error while creating recurring event.', [
                'user_id' => $user->id,
                'error_message' => $e->getMessage(),
            ]);
            // Re-throw the exception to be caught by the controller
            throw $e;
        }
    }
}