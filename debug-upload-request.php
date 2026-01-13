<?php
/**
 * Debug Upload Request - Detailed
 * Untuk melihat exactly apa yang diterima dari frontend
 */

use Slim\App;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * Get upload error message
 */
function getUploadErrorMessage($errorCode) {
    $messages = [
        UPLOAD_ERR_OK => 'OK',
        UPLOAD_ERR_INI_SIZE => 'Exceeds php.ini max_file_size',
        UPLOAD_ERR_FORM_SIZE => 'Exceeds form MAX_FILE_SIZE',
        UPLOAD_ERR_PARTIAL => 'Partial upload',
        UPLOAD_ERR_NO_FILE => 'No file uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'No temporary directory',
        UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
        UPLOAD_ERR_EXTENSION => 'Extension blocked',
    ];
    return $messages[$errorCode] ?? 'Unknown error';
}

return function (App $app) {
    // Debug endpoint khusus untuk upload
    $app->post('/debug/upload/{id}', function (Request $request, Response $response, array $args) {
        $debug = [
            'timestamp' => date('Y-m-d H:i:s'),
            'request_id' => $args['id'],
            'method' => $request->getMethod(),
            'content_type' => $request->getHeaderLine('Content-Type'),
            'content_length' => $request->getHeaderLine('Content-Length'),
            'all_headers' => array_map(function($values) {
                return implode(', ', $values);
            }, $request->getHeaders()),
        ];

        // Parsed body
        try {
            $parsed_body = $request->getParsedBody();
            $debug['parsed_body'] = $parsed_body;
            if (is_array($parsed_body)) {
                foreach ($parsed_body as $key => $value) {
                    $debug['parsed_body_debug'][$key] = [
                        'type' => gettype($value),
                        'value' => is_string($value) ? substr($value, 0, 100) : $value
                    ];
                }
            }
        } catch (Exception $e) {
            $debug['parsed_body_error'] = $e->getMessage();
        }

        // Uploaded files
        $files = $request->getUploadedFiles();
        $debug['uploaded_files_count'] = count($files);
        $debug['uploaded_files'] = [];
        
        foreach ($files as $fieldName => $file) {
            $debug['uploaded_files'][$fieldName] = [
                'client_filename' => $file->getClientFilename(),
                'client_media_type' => $file->getClientMediaType(),
                'size' => $file->getSize(),
                'error' => $file->getError(),
                'error_message' => getUploadErrorMessage($file->getError()),
            ];
        }

        // Query params
        $debug['query_params'] = $request->getQueryParams();

        $response->getBody()->write(json_encode($debug, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    });
};
