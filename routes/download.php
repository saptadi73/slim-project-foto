<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\DownloadService;
use App\Support\JsonResponder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/download', function (RouteCollectorProxy $download) {
        // Get all downloads
        $download->get('', function (Request $request, Response $response) {
            $downloads = DownloadService::getAll();
            return JsonResponder::success($response, $downloads, 'Downloads retrieved');
        });

        // Get download by ID
        $download->get('/{id}', function (Request $request, Response $response, array $args) {
            $dl = DownloadService::findById($args['id']);
            if ($dl) {
                return JsonResponder::success($response, $dl, 'Download retrieved');
            }
            return JsonResponder::error($response, 'Download not found', 404);
        });

        // Get downloads by user
        $download->get('/user/{id_user}', function (Request $request, Response $response, array $args) {
            $downloads = DownloadService::getByUser($args['id_user']);
            return JsonResponder::success($response, $downloads, 'User downloads retrieved');
        });

        // Get downloads by foto
        $download->get('/foto/{id_foto}', function (Request $request, Response $response, array $args) {
            $downloads = DownloadService::getByFoto($args['id_foto']);
            return JsonResponder::success($response, $downloads, 'Photo downloads retrieved');
        });

        // Create download
        $download->post('', function (Request $request, Response $response) {
            $data = $request->getParsedBody();
            
            if (!isset($data['id_foto']) || !isset($data['id_user'])) {
                return JsonResponder::error($response, 'id_foto and id_user are required', 400);
            }

            $dl = DownloadService::create(
                $data['id_foto'],
                $data['id_user'],
                $data['status'] ?? 'completed'
            );

            return JsonResponder::success($response, $dl, 'Download created', 201);
        });

        // Update download status
        $download->patch('/{id}/status', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['status'])) {
                return JsonResponder::error($response, 'Status is required', 400);
            }

            $updated = DownloadService::updateStatus($args['id'], $data['status']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Download status updated');
            }
            return JsonResponder::error($response, 'Download not found', 404);
        });

        // Delete download
        $download->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (DownloadService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Download deleted');
            }
            return JsonResponder::error($response, 'Download not found', 404);
        });
    });
};
