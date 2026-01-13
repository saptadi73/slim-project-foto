<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\PaketRentalService;
use App\Support\JsonResponder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/paket-rental', function (RouteCollectorProxy $paket) {
        // Get all paket rental
        $paket->get('', function (Request $request, Response $response) {
            $pakets = PaketRentalService::getAll();
            return JsonResponder::success($response, $pakets, 'Rental packages retrieved');
        });

        // Get paket rental by ID
        $paket->get('/{id}', function (Request $request, Response $response, array $args) {
            $paket = PaketRentalService::findByIdWithRentals($args['id']);
            if ($paket) {
                return JsonResponder::success($response, $paket, 'Rental package retrieved');
            }
            return JsonResponder::error($response, 'Rental package not found', 404);
        });

        // Create paket rental
        $paket->post('', function (Request $request, Response $response) {
            $data = $request->getParsedBody();
            
            if (!isset($data['nama']) || empty($data['nama']) || !isset($data['jumlah']) || !isset($data['harga'])) {
                return JsonResponder::error($response, 'Nama, jumlah, and harga are required', 400);
            }

            $paketBaru = PaketRentalService::create(
                $data['nama'],
                $data['jumlah'],
                $data['harga'],
                $data['deskripsi'] ?? null
            );

            return JsonResponder::success($response, $paketBaru, 'Rental package created', 201);
        });

        // Update paket rental
        $paket->put('/{id}', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            $updated = PaketRentalService::update(
                $args['id'],
                $data['nama'] ?? null,
                $data['jumlah'] ?? null,
                $data['harga'] ?? null,
                $data['deskripsi'] ?? null
            );

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Rental package updated');
            }
            return JsonResponder::error($response, 'Rental package not found', 404);
        });

        // Delete paket rental
        $paket->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (PaketRentalService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Rental package deleted');
            }
            return JsonResponder::error($response, 'Rental package not found', 404);
        });
    });
};
