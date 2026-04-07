<?php

declare(strict_types=1);

// Do not edit. Content will be replaced.
return [
    '/' => [
        'di' => [
            'blackcube/dboard-slim' => [
                'config/common/di/logger.php',
                'config/common/di/rbac.php',
            ],
            'blackcube/dboard' => [
                'config/common/di/dboard.php',
                'config/common/di/oauth2.php',
            ],
            'blackcube/dcore' => [
                'config/common/di.php',
            ],
            'blackcube/oauth2' => [
                'config/common/di.php',
            ],
            'yiisoft/log-target-file' => [
                'config/di.php',
            ],
            'yiisoft/rbac' => [
                'config/di.php',
            ],
            'yiisoft/router-fastroute' => [
                'config/di.php',
            ],
            'blackcube/fileprovider' => [
                'config/common/di.php',
            ],
            'yiisoft/assets' => [
                'config/di.php',
            ],
            'yiisoft/view' => [
                'config/di.php',
            ],
            'yiisoft/router' => [
                'config/di.php',
            ],
            'yiisoft/cache' => [
                'config/di.php',
            ],
            'yiisoft/aliases' => [
                'config/di.php',
            ],
            'yiisoft/form-model' => [
                'config/di.php',
            ],
            'yiisoft/yii-event' => [
                'config/di.php',
            ],
            'yiisoft/db' => [
                'config/di.php',
            ],
            'yiisoft/validator' => [
                'config/di.php',
            ],
            'yiisoft/translator' => [
                'config/di.php',
            ],
            'yiisoft/hydrator' => [
                'config/di.php',
            ],
            '/' => [
                'common/di/*.php',
            ],
        ],
        'di-web' => [
            'blackcube/dboard-slim' => [
                '$di',
                'config/web/di/application.php',
                'config/web/di/http.php',
                'config/web/di/router.php',
            ],
            'blackcube/ssr' => [
                'config/web/di.php',
            ],
            'yiisoft/request-provider' => [
                'config/di-web.php',
            ],
            'yiisoft/router-fastroute' => [
                'config/di-web.php',
            ],
            'yiisoft/yii-view-renderer' => [
                'config/di-web.php',
            ],
            'yiisoft/view' => [
                'config/di-web.php',
            ],
            'yiisoft/data-response' => [
                'config/di-web.php',
            ],
            'yiisoft/csrf' => [
                'config/di-web.php',
            ],
            'yiisoft/session' => [
                'config/di-web.php',
            ],
            'yiisoft/error-handler' => [
                'config/di-web.php',
            ],
            'yiisoft/yii-event' => [
                'config/di-web.php',
            ],
            '/' => [
                '$di',
                'web/di/*.php',
            ],
        ],
        'params-web' => [
            'blackcube/ssr' => [
                'config/web/params.php',
            ],
            'blackcube/dboard' => [
                'config/web/params.php',
            ],
            'yiisoft/yii-event' => [
                'config/params-web.php',
            ],
            '/' => [
                '$params',
                'web/params.php',
            ],
        ],
        'params' => [
            'blackcube/dboard' => [
                'config/common/params.php',
            ],
            'blackcube/dcore' => [
                'config/common/params.php',
            ],
            'blackcube/oauth2' => [
                'config/common/params.php',
            ],
            'yiisoft/db-migration' => [
                'config/params.php',
            ],
            'yiisoft/log-target-file' => [
                'config/params.php',
            ],
            'yiisoft/router-fastroute' => [
                'config/params.php',
            ],
            'yiisoft/yii-view-renderer' => [
                'config/params.php',
            ],
            'blackcube/fileprovider' => [
                'config/common/params.php',
            ],
            'yiisoft/assets' => [
                'config/params.php',
            ],
            'yiisoft/view' => [
                'config/params.php',
            ],
            'yiisoft/data-response' => [
                'config/params.php',
            ],
            'yiisoft/router' => [
                'config/params.php',
            ],
            'yiisoft/csrf' => [
                'config/params.php',
            ],
            'yiisoft/session' => [
                'config/params.php',
            ],
            'yiisoft/aliases' => [
                'config/params.php',
            ],
            'yiisoft/db' => [
                'config/params.php',
            ],
            'yiisoft/validator' => [
                'config/params.php',
            ],
            'yiisoft/translator' => [
                'config/params.php',
            ],
            'yiisoft/form' => [
                'config/params.php',
            ],
            'yiisoft/widget' => [
                'config/params.php',
            ],
            '/' => [
                'common/params.php',
            ],
        ],
        'bootstrap' => [
            'blackcube/dboard' => [
                'config/common/bootstrap.php',
            ],
            'blackcube/injector' => [
                'config/common/bootstrap.php',
            ],
            'yiisoft/form' => [
                'config/bootstrap.php',
            ],
            'yiisoft/widget' => [
                'config/bootstrap.php',
            ],
            '/' => [],
        ],
        'routes' => [
            'blackcube/dboard' => [
                'config/routes.php',
            ],
            '/' => [],
        ],
        'params-console' => [
            'blackcube/yii-assets' => [
                'config/console/params.php',
            ],
            'yiisoft/yii-console' => [
                'config/params-console.php',
            ],
            'yiisoft/yii-event' => [
                'config/params-console.php',
            ],
        ],
        'di-console' => [
            'yiisoft/db-migration' => [
                'config/di-console.php',
            ],
            'yiisoft/yii-console' => [
                'config/di-console.php',
            ],
            'yiisoft/yii-event' => [
                'config/di-console.php',
            ],
        ],
        'events-web' => [
            'yiisoft/request-provider' => [
                'config/events-web.php',
            ],
            'yiisoft/yii-view-renderer' => [
                'config/events-web.php',
            ],
            'yiisoft/log' => [
                'config/events-web.php',
            ],
            'yiisoft/middleware-dispatcher' => [
                'config/events-web.php',
            ],
            '/' => [
                '$events',
            ],
        ],
        'events-console' => [
            'yiisoft/yii-console' => [
                'config/events-console.php',
            ],
            'yiisoft/log' => [
                'config/events-console.php',
            ],
        ],
        'widgets' => [],
        'widgets-themes' => [],
        'di-delegates' => [
            '/' => [],
        ],
        'di-delegates-web' => [
            '/' => [
                '$di-delegates',
            ],
        ],
        'di-providers' => [
            '/' => [],
        ],
        'events' => [
            '/' => [],
        ],
        'bootstrap-web' => [
            '/' => [
                '$bootstrap',
            ],
        ],
    ],
];
