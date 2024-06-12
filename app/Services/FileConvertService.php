<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FileConvertService
{
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = env('API2CONVERT_API_KEY');
    }

    public function sendFileToConvert($url, string $toType = 'txt')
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

        return $this->returnResponse($response);
    }

    public function getJobStatus($jobId)
    {
        $response = Http::withHeaders([
            'x-oc-api-key' => $this->apiKey,
        ])->get("https://api.api2convert.com/v2/jobs/{$jobId}");

       return $this->returnResponse($response);
    }

    private function returnResponse($response)
    {
        if ($response->successful()) {
            return json_decode($response->body(),true);
        } else {
            return response()->json([
                'error' => 'Failed to fetch job status',
                'message' => $response->body(),
            ], $response->status());
        }
    }
}
