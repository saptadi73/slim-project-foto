<?php
/**
 * Debug Update Request
 * Endpoint khusus untuk debug apa yang diterima dari frontend
 */

use Slim\App;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    // Debug endpoint untuk melihat semua data yang diterima
    $app->map(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], '/debug/request/{id}', function (Request $request, Response $response, array $args) {
        $debug = [
            'method' => $request->getMethod(),
            'id' => $args['id'] ?? null,
            'headers' => $request->getHeaders(),
            'parsed_body' => $request->getParsedBody(),
            'uploaded_files' => array_map(function($file) {
                return [
                    'name' => $file->getClientFilename(),
                    'size' => $file->getSize(),
                    'error' => $file->getError(),
                    'type' => $file->getClientMediaType(),
                ];
            }, $request->getUploadedFiles()),
            'query_params' => $request->getQueryParams(),
            'content_type' => $request->getHeaderLine('Content-Type'),
        ];

        $response->getBody()->write(json_encode($debug, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    });
};
