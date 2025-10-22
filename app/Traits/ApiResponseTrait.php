<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponseTrait
{
    /**
     * Default success messages for common operations.
     *
     * @var array
     */
    protected array $successMessages = [
        'index' => 'Resources retrieved successfully.',
        'store' => 'Resource created successfully.',
        'show' => 'Resource retrieved successfully.',
        'update' => 'Resource updated successfully.',
        'destroy' => 'Resource deleted successfully.',
    ];

    /**
     * Return a success JSON response.
     *
     * @param mixed $data
     * @param string|null $message
     * @param int $code
     * @param string|null $operation
     * @return JsonResponse
     */
    protected function successResponse(mixed $data, ?string $message = null, int $code = 200, ?string $operation = null): JsonResponse
    {
        if ($message === null && $operation !== null && isset($this->successMessages[$operation])) {
            $message = $this->successMessages[$operation];
        } elseif ($message === null) {
            $message = 'Operation successful.'; // Fallback default message
        }

        $response = [
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ];

        if ($data instanceof LengthAwarePaginator) {
            $response['data'] = $data->items();
            $response['pagination'] = [
                'total' => $data->total(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ];
        }

        return response()->json($response, $code);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param int $code
     * @param array $errors
     * @return JsonResponse
     */
    protected function errorResponse(string $message, int $code, array $errors = []): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}
