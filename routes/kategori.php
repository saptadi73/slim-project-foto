<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\KategoriService;
use App\Support\JsonResponder;
use App\Support\RequestHelper;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/kategori', function (RouteCollectorProxy $kategori) {
        // Get all kategori
        $kategori->get('', function (Request $request, Response $response) {
            $categories = KategoriService::getAll();
            return JsonResponder::success($response, $categories, 'Categories retrieved');
        });

        // Get kategori by ID
        $kategori->get('/{id}', function (Request $request, Response $response, array $args) {
            $kategori = KategoriService::findByIdWithFoto($args['id']);
            if ($kategori) {
                return JsonResponder::success($response, $kategori, 'Category retrieved');
            }
            return JsonResponder::error($response, 'Category not found', 404);
        });

        // Create kategori with display photo
        $kategori->post('', function (Request $request, Response $response) {
            $data = $request->getParsedBody();
            $uploadedFiles = $request->getUploadedFiles();
            
            if (!isset($data['nama']) || empty($data['nama'])) {
                return JsonResponder::error($response, 'Nama is required', 400);
            }

            // Get uploaded file for display photo
            $foto_display = $uploadedFiles['url_foto'] ?? null;

            $category = KategoriService::create(
                $data['nama'],
                $data['deskripsi'] ?? null,
                $foto_display
            );

            return JsonResponder::success($response, $category, 'Category created', 201);
        });

        // Update kategori with optional display photo
        $kategori->put('/{id}', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            $uploadedFiles = $request->getUploadedFiles();
            
            // Debug logging
            if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
                error_log("=== UPDATE KATEGORI DEBUG ===");
                error_log("Method: " . $request->getMethod());
                error_log("ID: " . $args['id']);
                error_log("Content-Type: " . $request->getHeaderLine('Content-Type'));
                error_log("Parsed Body: " . json_encode($data, JSON_UNESCAPED_UNICODE));
                error_log("Uploaded Files: " . json_encode(array_keys($uploadedFiles)));
            }
            
            // Get uploaded file for display photo
            $foto_display = $uploadedFiles['url_foto'] ?? null;

            $updated = KategoriService::update(
                $args['id'],
                $data['nama'] ?? null,
                $data['deskripsi'] ?? null,
                $foto_display
            );

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Category updated');
            }
            return JsonResponder::error($response, 'Category not found', 404);
        });

        // Delete kategori
        $kategori->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (KategoriService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Category deleted');
            }
            return JsonResponder::error($response, 'Category not found', 404);
        });
    });
};
