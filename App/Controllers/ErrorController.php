<?php
    namespace App\Controllers;

    class ErrorController {
        /**
         * Show 404 Not Found error
         * @return void
         */
        public static function notFound($message = 'Page not found') {
            http_response_code(404);
            loadView('404', [  // Changed from 'error' to '404'
                'status' => '404',
                'message' => $message
            ]);
        }

        /**
         * Show 403 Unauthorized error
         * @return void
         */
        public static function unauthorized($message = 'You are not authorized to view this page') {
            http_response_code(403);
            loadView('404', [  // Changed from 'error' to '404'
                'status' => '403',
                'message' => $message
            ]);
        }
    }
?>