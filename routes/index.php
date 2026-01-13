<?php
use Slim\App;

return function (App $app) {
    // Debug routes
    if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
        (require __DIR__ . '/../debug-update-request.php')($app);
        (require __DIR__ . '/../debug-upload-request.php')($app);
    }
    
    // Test routes
    (require __DIR__ . '/test.php')($app);
    
    (require __DIR__ . '/auth.php')($app);
    (require __DIR__ . '/member.php')($app);
    
    (require __DIR__ . '/users.php')($app);
    (require __DIR__ . '/roles.php')($app);
    
    // Photo management routes
    (require __DIR__ . '/kategori.php')($app);
    (require __DIR__ . '/paket-rental.php')($app);
    (require __DIR__ . '/foto.php')($app);
    (require __DIR__ . '/download.php')($app);
    (require __DIR__ . '/rental.php')($app);
    (require __DIR__ . '/rental-orders.php')($app);
    (require __DIR__ . '/sale-orders.php')($app);
    
};
