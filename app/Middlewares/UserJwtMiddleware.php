<?php
namespace App\Middlewares;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use App\Support\JsonResponder;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response as SlimResponse;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Middleware untuk validasi JWT token User (Admin/System User)
 * Hanya menerima token dengan type = 'user'
 */
final class UserJwtMiddleware implements MiddlewareInterface
{
    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s+(.+)$/i', $authHeader, $m)) {
            return JsonResponder::error(new SlimResponse(401), 'Token not provided');
        }

        $token = trim($m[1]);
        $secret = $_ENV['JWT_SECRET'] ?? getenv('JWT_SECRET') ?: null;
        if (!$secret) {
            return JsonResponder::error(new SlimResponse(500), 'JWT secret not configured');
        }

        try {
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));
            
            // Validasi bahwa token adalah tipe 'user'
            if (!isset($decoded->type) || $decoded->type !== 'user') {
                return JsonResponder::error(new SlimResponse(403), 'Invalid token type. User token required.');
            }

            $request = $request->withAttribute('jwt', $decoded);
            $request = $request->withAttribute('user_id', $decoded->sub);
        } catch (\Throwable $e) {
            return JsonResponder::error(new SlimResponse(401), 'Invalid token: ' . $e->getMessage());
        }

        return $handler->handle($request);
    }
}
