<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Exception;
use Psr\Http\Message\ResponseInterface;

abstract readonly class AbstractController
{
    protected function jsonResponse(array $data, int $statusCode = 200): ResponseInterface
    {
        $response = new JsonResponse();
        $response->withHeader('Content-Type', 'application/json; charset=utf-8');
        
        $response->getBody()->write(
            $this->encodeJson($data)
        );
        
        return $response->withStatus($statusCode);
    }

    protected function errorResponse(string $message, int $statusCode = 400): ResponseInterface
    {
        return $this->jsonResponse([
            'status' => 'error',
            'message' => $message,
        ], $statusCode);
    }

    protected function successResponse(array $data = [], int $statusCode = 200): ResponseInterface
    {
        return $this->jsonResponse([
            'status' => 'success',
            'data' => $data
        ], $statusCode);
    }

    protected function notFoundResponse(string $message = 'Resource not found'): ResponseInterface
    {
        return $this->errorResponse($message, 404);
    }

    protected function serverErrorResponse(string $message = 'Internal server error'): ResponseInterface
    {
        return $this->errorResponse($message, 500);
    }

    protected function validationErrorResponse(string $message = 'Validation failed', array $errors = []): ResponseInterface
    {
        $data = ['message' => $message];
        if (!empty($errors)) {
            $data['errors'] = $errors;
        }
        
        return $this->jsonResponse($data, 422);
    }

    protected function encodeJson(array $data): string
    {
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @throws Exception
     */
    protected function getSessionId(): string
    {
        $sessionId = session_id();
        if (empty($sessionId)) {
            throw new Exception('Session id is empty');
        }

        return $sessionId;
    }
}
