<?php

namespace App\Traits;

use Illuminate\Http\Response;

trait ApiResponse
{
    protected function success($data = null, string $message = '', int $status = Response::HTTP_OK)
    {
        $response = [
            'status'  => 'success',
            'message' => $message,
        ];

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }

    protected function error(string $message, int $status = Response::HTTP_BAD_REQUEST, $data = null)
    {
        $response = [
            'status'  => 'error',
            'message' => $message,
        ];

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }
}
