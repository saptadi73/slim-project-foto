<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\FotoService;
use App\Support\JsonResponder;
use App\Support\RequestHelper;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/foto', function (RouteCollectorProxy $foto) {
        // Get all foto
        $foto->get('', function (Request $request, Response $response) {
            $fotos = FotoService::getAll(true);
            return JsonResponder::success($response, $fotos, 'Photos retrieved');
        });

        // Get foto by kategori
        $foto->get('/kategori/{id}', function (Request $request, Response $response, array $args) {
            $fotos = FotoService::getByKategori($args['id']);
            return JsonResponder::success($response, $fotos, 'Photos by category retrieved');
        });

        // Get foto by multiple kategoris (POST with array or query params)
        $foto->post('/kategoris', function (Request $request, Response $response) {
            $data = RequestHelper::getJsonBody($request);
            $kategori_ids = $data['kategori_ids'] ?? [];
            $active = $data['active'] ?? true;
            
            if (empty($kategori_ids)) {
                return JsonResponder::error($response, 'kategori_ids array is required', 400);
            }

            $fotos = FotoService::getByMultipleKategoris($kategori_ids, $active);
            return JsonResponder::success($response, $fotos, 'Photos by multiple categories retrieved');
        });

        // Get rental foto
        $foto->get('/rental/available', function (Request $request, Response $response) {
            $fotos = FotoService::getRental();
            return JsonResponder::success($response, $fotos, 'Rental photos retrieved');
        });

        // Get foto by ID
        $foto->get('/{id}', function (Request $request, Response $response, array $args) {
            $fotoData = FotoService::findById($args['id']);
            if ($fotoData) {
                return JsonResponder::success($response, $fotoData, 'Photo retrieved');
            }
            return JsonResponder::error($response, 'Photo not found', 404);
        });

        // Create foto
        $foto->post('', function (Request $request, Response $response) {
            $data = RequestHelper::getJsonBody($request);
            $files = RequestHelper::pickUploadedFiles($request, [
                'foto_thumbnail',
                'foto_watermark',
                'foto_download',
            ]);
            
            if (!isset($data['judul']) || !isset($data['harga']) || !isset($data['id_kategori'])) {
                return JsonResponder::error($response, 'Judul, harga, and id_kategori are required', 400);
            }

            $fotoData = FotoService::create(
                $data['judul'],
                $data['harga'],
                $data['id_kategori'],
                $files['foto_thumbnail'],
                $files['foto_watermark'],
                $files['foto_download'],
                $data['is_rental'] ?? false
            );

            return JsonResponder::success($response, $fotoData, 'Photo created', 201);
        });

        // Update foto
        $foto->put('/{id}', function (Request $request, Response $response, array $args) {
            // PUT with JSON (text only, no file upload)
            $data = RequestHelper::getJsonBody($request);
            $files = RequestHelper::pickUploadedFiles($request, [
                'foto_thumbnail',
                'foto_watermark',
                'foto_download',
            ]);
            
            $updated = FotoService::update(
                $args['id'], 
                $data,
                $files['foto_thumbnail'],
                $files['foto_watermark'],
                $files['foto_download']
            );

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Photo updated');
            }
            return JsonResponder::error($response, 'Photo not found', 404);
        });

        // Update foto with file upload (POST with _method=PUT)
        $foto->post('/{id}', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody() ?: [];
            
            // Check if this is PUT via method override
            if (isset($data['_method']) && strtoupper($data['_method']) === 'PUT') {
                unset($data['_method']); // Remove _method from data
                
                $files = RequestHelper::pickUploadedFiles($request, [
                    'foto_thumbnail',
                    'foto_watermark',
                    'foto_download',
                ]);
                
                $updated = FotoService::update(
                    $args['id'], 
                    $data,
                    $files['foto_thumbnail'],
                    $files['foto_watermark'],
                    $files['foto_download']
                );

                if ($updated) {
                    return JsonResponder::success($response, $updated, 'Photo updated');
                }
                return JsonResponder::error($response, 'Photo not found', 404);
            }
            
            return JsonResponder::error($response, 'Invalid request method', 400);
        });

        // Toggle active status
        $foto->patch('/{id}/toggle', function (Request $request, Response $response, array $args) {
            $updated = FotoService::toggleActive($args['id']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Photo status toggled');
            }
            return JsonResponder::error($response, 'Photo not found', 404);
        });

        // Delete foto
        $foto->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (FotoService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Photo deleted');
            }
            return JsonResponder::error($response, 'Photo not found', 404);
        });
    });
};
