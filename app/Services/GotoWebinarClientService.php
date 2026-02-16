<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Registrant;
use App\Models\Webinar;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;


class GotoWebinarClientService
{
    private Client $http;

    private string $clientId;
    private string $clientSecret;
    private string $accessToken;
    private string $basicToken;
    private string $pat;
    private string $organizerKey;

    public function __construct(
        string $clientId,
        string $clientSecret,
        string $basicToken,
        string $pat,
        string $organizerKey
    )
    {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->basicToken = $basicToken;
        $this->organizerKey = $organizerKey;
        $this->pat = $pat;
        $this->accessToken = $this->getAccessToken();
        $this->http = new Client([
            'base_uri' => 'https://api.getgo.com/G2W/rest/',
        ]);

    }

    // Create webinar
    public function createWebinar(Webinar $webinar)
    {
        $data = $this->webinarDTO($webinar);

        try {
            $response = $this->http->post(
                "organizers/{$this->organizerKey}/webinars",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$this->accessToken}",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => $data, // <<< important
                ]
            );
            $response = json_decode($response->getBody()->getContents(), true);
            return $response['webinarKey'];

        } catch (GuzzleException $e) {
            throw new \RuntimeException('GoToWebinar API error: ' . $e->getMessage());
        }
    }

    // Update webinar
    public function updateWebinar(Webinar $webinar)
    {
        $webinarKey = $webinar->webinar_key;
        $data = $this->webinarDTO($webinar);
        $response = $this->http->put("organizers/{$this->organizerKey}/webinars/{$webinarKey}", [
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'json' => $data, // <<< important
        ]);
        try {
            $response = $this->http->put("organizers/{$this->organizerKey}/webinars/{$webinarKey}", [
                'headers' => [
                    'Authorization' => "Bearer {$this->accessToken}",
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => $data, // <<< important
            ]);
            $response = json_decode($response->getBody()->getContents(), true);
            return $response;
        } catch (GuzzleException $e) {
            throw new \RuntimeException('GoToWebinar API error: ' . $e->getMessage());
        }
    }

    public function deleteWebinar(Webinar $webinar): array
    {
        $webinarKey = $webinar->webinar_key;
        try {
            $response = $this->http->delete("organizers/{$this->organizerKey}/webinars/{$webinarKey}", [
                'headers' => [
                    'Authorization' => "Bearer {$this->accessToken}",
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ]
//                'json' => $data, // <<< important
            ]);
            return json_decode($response->getBody()->getContents(), true);

        } catch (GuzzleException $e) {
            throw new \RuntimeException('GoToWebinar API error: ' . $e->getMessage());
        }
    }

    // Register participant
    public function createRegistrant(string $webinarKey, Registrant $registrant): array
    {
        $data = $this->registrantDTO($registrant);

        try {
            $response = $this->http->post(
                "organizers/{$this->organizerKey}/webinars/{$webinarKey}/registrants",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$this->accessToken}",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => $data, // <<< important
                ]
            );
            $response = json_decode($response->getBody()->getContents(), true);
            return $response;

        } catch (GuzzleException $e) {
            throw new \RuntimeException('GoToWebinar API error: ' . $e->getMessage());
        }
    }
    public function deleteRegistrant(string $webinarKey, Registrant $registrant)
    {

        try {
            $response = $this->http->delete(
                "organizers/{$this->organizerKey}/webinars/{$webinarKey}/registrants/{$registrant->registrant_key}",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$this->accessToken}",
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ]
                ]
            );
            $response = json_decode($response->getBody()->getContents(), true);
            return $response;

        } catch (GuzzleException $e) {
            throw new \RuntimeException('GoToWebinar API error: ' . $e->getMessage());
        }
    }

    public function getAccessToken(): string
    {
        try {
            $http = new Client([
                'base_uri' => 'https://authentication.logmeininc.com',
            ]);

            $response = $http->post('/oauth/token', [
                'headers' => [
                    'Authorization' => "Basic {$this->basicToken}", // Base64: client_id:client_secret
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [   // <- IMPORTANT: x-www-form-urlencoded
                    'grant_type' => 'personal_access_token',
                    'pat' => $this->pat
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(), true);
            return $response['access_token'];

        } catch (GuzzleException $e) {
            throw new \RuntimeException('GoToWebinar API error: ' . $e->getMessage());
        }
    }

    public function webinarDTO(Webinar $webinar){
        $startTime = (new \DateTime($webinar->start_time, new \DateTimeZone('Asia/Dubai')))
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s\Z');

        $endTime = (new \DateTime($webinar->end_time, new \DateTimeZone('Asia/Dubai')))
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s\Z');
        return [
            'subject' => $webinar->name,
            'description' => $webinar->description,
            'times' => [
                [
                'startTime' => $startTime,
                'endTime' => $endTime,
                ]
            ]
        ];
    }
    public function registrantDTO(Registrant $registrant){
        return [
            'firstName' => $registrant->first_name,
            'lastName' => $registrant->last_name,
            'email' => $registrant->email,
        ];
    }

}
