<?php


namespace app;

class ErrorHandler
{
    public function __construct()
    {
        if(DEBUG){
            error_reporting(-1);
        }else{
            error_reporting(0);
        }
        set_exception_handler([$this, 'exceptionHandler']);
        set_error_handler([$this, 'errorHandler']);
        ob_start();
        register_shutdown_function([$this, 'fatalErrorHandler']);
    }

    public function errorHandler($errno, $errstr, $errfile, $errline)
    {
        $this->logError($errstr, $errfile, $errline);
        $this->displayError($errno, $errstr, $errfile, $errline);
    }

    public function fatalErrorHandler()
    {
        $error = error_get_last();
        if(!empty($error) && $error['type'] & (E_ERROR | E_PARSE | E_COMPILE_ERROR |
        E_CORE_ERROR)){
            $this->logError($error['message'], $error['file'], $error['line']);
            ob_end_clean();
            $this->displayError($error['type'], $error['message'], $error['file'],
                $error['line']);
        } else {
            ob_end_flush();
        }
    }

    public function exceptionHandler(\Throwable $e)
    {
        $this->logError($e->getMessage(), $e->getFile(), $e->getLine());
        $this->displayError('Exception', $e->getMessage(), $e->getFile(),
            $e->getLine(), $e->getCode());
    }

    protected function logError($message = '', $file = '', $line = '')
    {
        file_put_contents(LOGS . '/errors.log',
            '[' . date('Y-m-d H:i:s') . '] Text error: ' . $message .
            ' | File: ' . $file . ' | String: ' . $line . PHP_EOL . '================' . PHP_EOL,
            FILE_APPEND );
    }

    protected function displayError($errno, $errstr, $errfile, $errline, $responce = 500)
    {
        if($responce == 0){
            $responce = 404;
        }
        http_response_code($responce);
        if($responce == 404 && !DEBUG){
            require  WWW . '/errors/404.php';
            die;
        }
        if(DEBUG){
            require WWW . '/errors/development.php';
        } else {
            require WWW . '/errors/production.php';
        }
        die;
    }

    public static function notification($path, $message='', $type=''): void
    {
        if ($message != '') $_SESSION[$type] = $message;
        header($path);
        die;
    }

}