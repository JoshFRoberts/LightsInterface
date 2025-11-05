<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class LightService
{
    public function __construct(

    ) {
    }

    /**
     * @throws ConnectionException
     */
    public function getLights(): array
    {
        try {
            return Http::get(config('hue-bridge.url') . 'api/' . config('hue-bridge.api_token') . '/lights/')
                ->json();
        } catch (ConnectionException $e) {
            throw new ConnectionException($e->getMessage());
        }
    }

    /**
     * @throws ConnectionException
     */
    public function getLight($lampID): array
    {
        try {
            return Http::get(config('hue-bridge.url') . 'api/' . config('hue-bridge.api_token') . '/lights/' . $lampID)
                ->json();
        } catch (ConnectionException $e) {
            throw new ConnectionException($e->getMessage());
        }
    }

    /**
     * @throws ConnectionException
     */
    public function switchLight($lampID)
    {
        $res = $this->getLight($lampID);
        try {
            return Http::put(config('hue-bridge.url') . 'api/' . config('hue-bridge.api_token') . '/lights/' . $lampID . '/state', [
                'on' => ! Arr::get($res, 'state.on'),
            ]);
        } catch (ConnectionException $e) {
            throw new ConnectionException($e->getMessage());
        }
    }
}
