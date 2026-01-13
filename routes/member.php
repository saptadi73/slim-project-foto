<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Services\MemberService;
use App\Support\JsonResponder;
use App\Support\RequestHelper;
use App\Middlewares\MemberJwtMiddleware;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

return function (App $app) {
    $app->group('/member', function (RouteCollectorProxy $member) {
        // PUBLIC ENDPOINTS (tidak perlu JWT)
        
        // Get all members (public)
        $member->get('', function (Request $request, Response $response) {
            $members = MemberService::getAll();
            return JsonResponder::success($response, $members, 'Members retrieved');
        });

        // Register member
        $member->post('/register', function (Request $request, Response $response) {
            $data = RequestHelper::getJsonBody($request);
            
            // Validasi required fields
            if (!isset($data['nama']) || !isset($data['email']) || !isset($data['password'])) {
                return JsonResponder::error($response, 'Nama, email, and password are required', 400);
            }

            // Validasi email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return JsonResponder::error($response, 'Email format is invalid', 400);
            }

            // Validasi password length
            if (strlen($data['password']) < 6) {
                return JsonResponder::error($response, 'Password must be at least 6 characters', 400);
            }

            $result = MemberService::create(
                $data['nama'],
                $data['email'],
                $data['password'],
                $data['no_hp'] ?? null,
                $data['alamat'] ?? null,
                $data['kota'] ?? null,
                $data['provinsi'] ?? null,
                $data['kode_pos'] ?? null
            );

            // Check if result is error
            if (isset($result['error'])) {
                return JsonResponder::error($response, $result['error'], 400);
            }

            return JsonResponder::success($response, $result, 'Member registered successfully', 201);
        });

        // Login member
        $member->post('/login', function (Request $request, Response $response) {
            $data = RequestHelper::getJsonBody($request);
            
            if (!isset($data['email']) || !isset($data['password'])) {
                return JsonResponder::error($response, 'Email and password are required', 400);
            }

            $result = MemberService::login($data['email'], $data['password']);

            if (isset($result['error'])) {
                return JsonResponder::error($response, $result['error'], 401);
            }

            return JsonResponder::success($response, $result, 'Login successful');
        });
    });

    // PROTECTED MEMBER ENDPOINTS (require JWT token with type='member')
    $app->group('/member', function (RouteCollectorProxy $member) {
        // Get member profile
        $member->get('/profile', function (Request $request, Response $response) {
            $jwt = $request->getAttribute('jwt');
            $memberData = MemberService::findById($jwt->sub);
            
            if ($memberData) {
                return JsonResponder::success($response, $memberData, 'Member profile retrieved');
            }
            return JsonResponder::error($response, 'Member not found', 404);
        });

        // Get member by ID (protected)
        $member->get('/{id}', function (Request $request, Response $response, array $args) {
            $jwt = $request->getAttribute('jwt');
            // Only allow user to view their own profile or admin can view any
            if ($jwt->sub !== $args['id']) {
                return JsonResponder::error($response, 'Unauthorized', 403);
            }
            
            $memberData = MemberService::findById($args['id']);
            if ($memberData) {
                return JsonResponder::success($response, $memberData, 'Member retrieved');
            }
            return JsonResponder::error($response, 'Member not found', 404);
        });

        // Update member profile (protected)
        $member->put('/{id}', function (Request $request, Response $response, array $args) {
            $jwt = $request->getAttribute('jwt');
            // Only allow user to update their own profile
            if ($jwt->sub !== $args['id']) {
                return JsonResponder::error($response, 'Unauthorized', 403);
            }

            $data = RequestHelper::getJsonBody($request);
            
            $updated = MemberService::update($args['id'], $data);

            if (isset($updated['error'])) {
                return JsonResponder::error($response, $updated['error'], 400);
            }

            if ($updated) {
                return JsonResponder::success($response, $updated, 'Member updated');
            }
            return JsonResponder::error($response, 'Member not found', 404);
        });

        // Change password (protected)
        $member->post('/{id}/change-password', function (Request $request, Response $response, array $args) {
            $jwt = $request->getAttribute('jwt');
            // Only allow user to change their own password
            if ($jwt->sub !== $args['id']) {
                return JsonResponder::error($response, 'Unauthorized', 403);
            }

            $data = RequestHelper::getJsonBody($request);
            
            if (!isset($data['old_password']) || !isset($data['new_password'])) {
                return JsonResponder::error($response, 'Old password and new password are required', 400);
            }

            $result = MemberService::changePassword(
                $args['id'],
                $data['old_password'],
                $data['new_password']
            );

            if (isset($result['error'])) {
                return JsonResponder::error($response, $result['error'], 400);
            }

            return JsonResponder::success($response, $result, 'Password changed successfully');
        });

        // Delete member (protected)
        $member->delete('/{id}', function (Request $request, Response $response, array $args) {
            $jwt = $request->getAttribute('jwt');
            // Only allow user to delete their own account
            if ($jwt->sub !== $args['id']) {
                return JsonResponder::error($response, 'Unauthorized', 403);
            }

            if (MemberService::delete($args['id'])) {
                return JsonResponder::success($response, null, 'Member deleted');
            }
            return JsonResponder::error($response, 'Member not found', 404);
        });
    })->add(new MemberJwtMiddleware());
};


