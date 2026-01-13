<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\RentalService;
use App\Support\JsonResponder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/rental', function (RouteCollectorProxy $rental) {
        // Get all rentals
        $rental->get('', function (Request $request, Response $response) {
            $rentals = RentalService::getAll();
            return JsonResponder::success($response, $rentals, 'Rentals retrieved');
        });

        // Get rental by ID
        $rental->get('/{id}', function (Request $request, Response $response, array $args) {
            $rentalData = RentalService::findById($args['id']);
            if ($rentalData) {
                return JsonResponder::success($response, $rentalData, 'Rental retrieved');
            }
            return JsonResponder::error($response, 'Rental not found', 404);
        });

        // Get rentals by member
        $rental->get('/member/{id_member}', function (Request $request, Response $response, array $args) {
            $rentals = RentalService::getByMember($args['id_member']);
            return JsonResponder::success($response, $rentals, 'Member rentals retrieved');
        });

        // Get active rentals by member
        $rental->get('/member/{id_member}/active', function (Request $request, Response $response, array $args) {
            $rentals = RentalService::getActiveByMember($args['id_member']);
            return JsonResponder::success($response, $rentals, 'Active member rentals retrieved');
        });

        // Create rental
        $rental->post('', function (Request $request, Response $response) {
            $data = $request->getParsedBody();
            
            if (!isset($data['id_member']) || !isset($data['id_paket_rental']) || 
                !isset($data['id_foto']) || !isset($data['jenis_cetak'])) {
                return JsonResponder::error($response, 'id_member, id_paket_rental, id_foto, and jenis_cetak are required', 400);
            }

            // Validate jenis_cetak
            if (!in_array($data['jenis_cetak'], ['landscape', 'portrait'])) {
                return JsonResponder::error($response, 'jenis_cetak must be landscape or portrait', 400);
            }

            $rentalData = RentalService::create(
                $data['id_member'],
                $data['id_paket_rental'],
                $data['id_foto'],
                $data['jenis_cetak'],
                $data['jumlah'] ?? 1,
                $data['foto_ids'] ?? []
            );

            return JsonResponder::success($response, $rentalData, 'Rental created', 201);
        });

        // Add foto to rental
        $rental->post('/{id}/foto', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['id_foto'])) {
                return JsonResponder::error($response, 'id_foto is required', 400);
            }

            $updated = RentalService::addFoto($args['id'], $data['id_foto']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Photo added to rental');
            }
            return JsonResponder::error($response, 'Rental not found', 404);
        });

        // Remove foto from rental
        $rental->delete('/{id}/foto/{id_foto}', function (Request $request, Response $response, array $args) {
            $updated = RentalService::removeFoto($args['id'], $args['id_foto']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Photo removed from rental');
            }
            return JsonResponder::error($response, 'Rental not found', 404);
        });

        // Update rental status
        $rental->patch('/{id}/status', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['status'])) {
                return JsonResponder::error($response, 'Status is required', 400);
            }

            $updated = RentalService::updateStatus($args['id'], $data['status']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Rental status updated');
            }
            return JsonResponder::error($response, 'Rental not found', 404);
        });

        // Delete rental
        $rental->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (RentalService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Rental deleted');
            }
            return JsonResponder::error($response, 'Rental not found', 404);
        });
    });
};
