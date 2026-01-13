<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\RentalFotoService;
use App\Support\JsonResponder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/rental-orders', function (RouteCollectorProxy $orders) {
        
        // Get all rental orders
        $orders->get('', function (Request $request, Response $response) {
            $rentalOrders = RentalFotoService::getAll();
            return JsonResponder::success($response, $rentalOrders, 'Rental orders retrieved');
        });

        // Get rental order by ID
        $orders->get('/{id}', function (Request $request, Response $response, array $args) {
            $rentalOrder = RentalFotoService::findById($args['id']);
            if ($rentalOrder) {
                return JsonResponder::success($response, $rentalOrder, 'Rental order retrieved');
            }
            return JsonResponder::error($response, 'Rental order not found', 404);
        });

        // Get rental orders by member
        $orders->get('/member/{id_member}', function (Request $request, Response $response, array $args) {
            $rentalOrders = RentalFotoService::getByMember($args['id_member']);
            return JsonResponder::success($response, $rentalOrders, 'Member rental orders retrieved');
        });

        // Get rental orders by status
        $orders->get('/status/{status}', function (Request $request, Response $response, array $args) {
            $rentalOrders = RentalFotoService::getByStatus($args['status']);
            return JsonResponder::success($response, $rentalOrders, 'Rental orders by status retrieved');
        });

        // Create rental order
        $orders->post('', function (Request $request, Response $response) {
            $data = $request->getParsedBody();
            
            if (!isset($data['tanggal']) || !isset($data['id_member']) || 
                !isset($data['id_paket_rental']) || !isset($data['alamat']) || 
                !isset($data['no_hp']) || !isset($data['jumlah_foto'])) {
                return JsonResponder::error($response, 'tanggal, id_member, id_paket_rental, alamat, no_hp, and jumlah_foto are required', 400);
            }

            try {
                $rentalOrder = RentalFotoService::create(
                    $data['tanggal'],
                    $data['id_member'],
                    $data['id_paket_rental'],
                    $data['alamat'],
                    $data['no_hp'],
                    $data['jumlah_foto'],
                    $data['email'] ?? null,
                    $data['status'] ?? 'pending'
                );
                return JsonResponder::success($response, $rentalOrder, 'Rental order created', 201);
            } catch (\Exception $e) {
                return JsonResponder::error($response, $e->getMessage(), 400);
            }
        });

        // Update rental order
        $orders->put('/{id}', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            $updated = RentalFotoService::update($args['id'], $data);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Rental order updated');
            }
            return JsonResponder::error($response, 'Rental order not found', 404);
        });

        // Add line item to rental order
        $orders->post('/{id}/items', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['id_foto']) || !isset($data['jumlah'])) {
                return JsonResponder::error($response, 'id_foto and jumlah are required', 400);
            }

            try {
                $updated = RentalFotoService::addLineItem(
                    $args['id'],
                    $data['id_foto'],
                    $data['jumlah'] ?? 1
                );

                if ($updated) {
                    return JsonResponder::success($response, $updated, 'Line item added to rental order');
                }
                return JsonResponder::error($response, 'Rental order not found', 404);
            } catch (\Exception $e) {
                return JsonResponder::error($response, $e->getMessage(), 400);
            }
        });

        // Remove line item from rental order
        $orders->delete('/{id}/items/{id_rental}', function (Request $request, Response $response, array $args) {
            $updated = RentalFotoService::removeLineItem($args['id'], $args['id_rental']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Line item removed from rental order');
            }
            return JsonResponder::error($response, 'Rental order or line item not found', 404);
        });

        // Recalculate rental order total
        $orders->post('/{id}/recalculate-total', function (Request $request, Response $response, array $args) {
            if (RentalFotoService::recalculateTotal($args['id'])) {
                $rentalOrder = RentalFotoService::findById($args['id']);
                return JsonResponder::success($response, $rentalOrder, 'Total recalculated');
            }
            return JsonResponder::error($response, 'Rental order not found', 404);
        });

        // Update rental order status
        $orders->patch('/{id}/status', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['status'])) {
                return JsonResponder::error($response, 'Status is required', 400);
            }

            $updated = RentalFotoService::updateStatus($args['id'], $data['status']);

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Rental order status updated');
            }
            return JsonResponder::error($response, 'Rental order not found', 404);
        });

        // Delete rental order
        $orders->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (RentalFotoService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Rental order deleted');
            }
            return JsonResponder::error($response, 'Rental order not found', 404);
        });

        // Get rental order statistics
        $orders->get('/stats/summary', function (Request $request, Response $response) {
            $stats = RentalFotoService::getStatistics();
            return JsonResponder::success($response, $stats, 'Rental order statistics retrieved');
        });
    });
};
