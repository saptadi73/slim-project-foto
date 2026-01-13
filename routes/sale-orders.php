<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\SaleOrderService;
use App\Services\SaleOrderLineService;
use App\Support\JsonResponder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/sale-orders', function (RouteCollectorProxy $orders) {
        // Get all sale orders
        $orders->get('', function (Request $request, Response $response) {
            $saleOrders = SaleOrderService::getAll();
            return JsonResponder::success($response, $saleOrders, 'Sale orders retrieved');
        });

        // Get sale order by ID
        $orders->get('/{id}', function (Request $request, Response $response, array $args) {
            $orderData = SaleOrderService::findById($args['id']);
            if ($orderData) {
                return JsonResponder::success($response, $orderData, 'Sale order retrieved');
            }
            return JsonResponder::error($response, 'Sale order not found', 404);
        });

        // Get orders by status
        $orders->get('/status/{status}', function (Request $request, Response $response, array $args) {
            $ordersList = SaleOrderService::getByStatus($args['status']);
            return JsonResponder::success($response, $ordersList, 'Sale orders by status retrieved');
        });

        // Get orders by date range
        $orders->get('/date-range/{start}/{end}', function (Request $request, Response $response, array $args) {
            $ordersList = SaleOrderService::getByDateRange($args['start'], $args['end']);
            return JsonResponder::success($response, $ordersList, 'Sale orders by date range retrieved');
        });

        // Get orders by buyer name
        $orders->get('/buyer/{nama}', function (Request $request, Response $response, array $args) {
            $ordersList = SaleOrderService::getByBuyerName($args['nama']);
            return JsonResponder::success($response, $ordersList, 'Sale orders by buyer name retrieved');
        });

        // Get orders by member ID
        $orders->get('/member/{id_member}', function (Request $request, Response $response, array $args) {
            $ordersList = SaleOrderService::getByMember($args['id_member']);
            return JsonResponder::success($response, $ordersList, 'Sale orders by member retrieved');
        });

        // Create sale order
        $orders->post('', function (Request $request, Response $response) {
            $data = $request->getParsedBody();
            
            if (!isset($data['tanggal']) || !isset($data['nama_pembeli']) || 
                !isset($data['alamat']) || !isset($data['no_hp'])) {
                return JsonResponder::error($response, 'tanggal, nama_pembeli, alamat, and no_hp are required', 400);
            }

            $orderData = SaleOrderService::create(
                $data['tanggal'],
                $data['nama_pembeli'],
                $data['alamat'],
                $data['no_hp'],
                $data['email'] ?? null,
                $data['id_member'] ?? null,
                $data['status'] ?? 'pending'
            );

            return JsonResponder::success($response, $orderData, 'Sale order created', 201);
        });

        // Update sale order
        $orders->put('/{id}', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            $updated = SaleOrderService::update($args['id'], $data);
            if ($updated) {
                return JsonResponder::success($response, $updated, 'Sale order updated');
            }
            return JsonResponder::error($response, 'Sale order not found', 404);
        });

        // Update status
        $orders->patch('/{id}/status', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['status'])) {
                return JsonResponder::error($response, 'Status is required', 400);
            }

            $updated = SaleOrderService::updateStatus($args['id'], $data['status']);
            if ($updated) {
                return JsonResponder::success($response, $updated, 'Sale order status updated');
            }
            return JsonResponder::error($response, 'Sale order not found', 404);
        });

        // Recalculate total
        $orders->post('/{id}/recalculate-total', function (Request $request, Response $response, array $args) {
            $updated = SaleOrderService::recalculateTotal($args['id']);
            if ($updated) {
                return JsonResponder::success($response, $updated, 'Sale order total recalculated');
            }
            return JsonResponder::error($response, 'Sale order not found', 404);
        });

        // Delete sale order
        $orders->delete('/{id}', function (Request $request, Response $response, array $args) {
            if (SaleOrderService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Sale order deleted');
            }
            return JsonResponder::error($response, 'Sale order not found', 404);
        });

        // Get statistics
        $orders->get('/stats/summary', function (Request $request, Response $response) {
            $stats = SaleOrderService::getStatistics();
            return JsonResponder::success($response, $stats, 'Statistics retrieved');
        });
    });

    // Sale Order Line Items Endpoints
    $app->group('/sale-orders/{order_id}/items', function (RouteCollectorProxy $items) {
        // Add line item to order
        $items->post('', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['id_foto']) || !isset($data['nama_foto']) || !isset($data['harga'])) {
                return JsonResponder::error($response, 'id_foto, nama_foto, and harga are required', 400);
            }

            $lineItem = SaleOrderService::addLineItem(
                $args['order_id'],
                $data['id_foto'],
                $data['nama_foto'],
                $data['harga'],
                $data['qty'] ?? 1
            );

            if ($lineItem) {
                return JsonResponder::success($response, $lineItem, 'Line item added', 201);
            }
            return JsonResponder::error($response, 'Sale order not found', 404);
        });

        // Update line item quantity
        $items->patch('/{line_id}', function (Request $request, Response $response, array $args) {
            $data = $request->getParsedBody();
            
            if (!isset($data['qty'])) {
                return JsonResponder::error($response, 'qty is required', 400);
            }

            $updated = SaleOrderService::updateLineItem(
                $args['order_id'],
                $args['line_id'],
                $data['qty']
            );

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Line item updated');
            }
            return JsonResponder::error($response, 'Line item or order not found', 404);
        });

        // Remove line item
        $items->delete('/{line_id}', function (Request $request, Response $response, array $args) {
            if (SaleOrderService::removeLineItem($args['order_id'], $args['line_id'])) {
                return JsonResponder::success($response, null, 'Line item removed');
            }
            return JsonResponder::error($response, 'Line item or order not found', 404);
        });
    });
};
