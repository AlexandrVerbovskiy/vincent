<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FileConvertService
{
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = env('API2CONVERT_API_KEY');
    }

    public function convert(string $url, string $toType = 'txt'): false|array
    {
        $job = $this->sendFileToConvert($url, $toType);
        $downloaded = $this->awaitDownload($job['id']);

        if ($downloaded) {
            $uri = $downloaded['output'][0]['uri'];
            $convertedFileName = addTimeStampToFileName($downloaded['output'][0]['filename']);

            $convertedUrl = $this->downloadFile($uri, $convertedFileName);

            return [
                'converted_url' => $convertedUrl,
                'converted_name' => $convertedFileName,
            ];
        } else {
            return false;
        }
    }

    public function sendFileToConvert($url, string $toType = 'txt'): array
    {
        $response = Http::withHeaders([
            'x-oc-api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.api2convert.com/v2/jobs', [
            'input' => [
                [
                    'type' => 'remote',
                    'source' => $url,
                ]
            ],
            'conversion' => [
                [
                    'category' => 'document',
                    'target' => "$toType",
                    'options' => [
                        'language' => 'eng',
                    ]
                ]
            ]
        ]);

        return $this->returnJson($response);
    }

    public function getJobStatus(string $jobId): Response
    {
        return Http::withHeaders([
            'x-oc-api-key' => $this->apiKey,
        ])->get("https://api.api2convert.com/v2/jobs/{$jobId}");
    }

    public function awaitDownload($jobId, $retryCount = 0)
    {
        if ($retryCount > 5) {
            return false;
        }

        $response = $this->getJobStatus($jobId);

        if ($response->successful()) {
            $body = json_decode($response->body(), true);

            if ($body['status']['code'] !== 'completed') {
                if ($retryCount < 5) {
                    sleep(10);
                    return $this->awaitDownload($jobId, $retryCount + 1);
                } else {
                    return false;
                }
            } else {
                return $this->returnJson($response);
            }
        } else {
            return false;
        }
    }

    public function downloadFile(string $url, string $convertedFileName): string|null
    {
        $response = Http::get($url);

        if ($response->successful()) {
            $filePath = "letter_of_credits/converted/$convertedFileName";
            Storage::put($filePath, $response->body());

            return Storage::url($filePath);
        }

        return null;
    }

    protected function returnJson($response)
    {
        if ($response->successful()) {
            return json_decode($response->body(), true);
        } else {
            return response()->json([
                'error' => 'Failed to fetch job status',
                'message' => $response->body(),
            ], $response->status());
        }
    }
}
