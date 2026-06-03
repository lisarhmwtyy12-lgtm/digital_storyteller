<?php
/**
 * ========================================
 * BASE CONTROLLER CLASS
 * ========================================
 * 
 * Parent class untuk semua controller
 * Berisi method-method umum untuk handle request
 * 
 * Konsep OOP:
 * - Parent class dengan method reusable
 * - Child class (StoryController, AuthController, dll) override sesuai kebutuhan
 * 
 * Usage:
 * class StoryController extends BaseController { ... }
 */

class BaseController
{
    /**
     * View template engine
     * @var BaseTemplate
     */
    protected $view;

    /**
     * Request data (GET, POST, etc)
     * @var array
     */
    protected $request = [];

    /**
     * Response data untuk view
     * @var array
     */
    protected $data = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->collectRequestData();
    }

    /**
     * Kumpulkan semua request data
     * @return void
     */
    protected function collectRequestData()
    {
        $this->request = [
            'method' => $_SERVER['REQUEST_METHOD'],
            'get' => $_GET ?? [],
            'post' => $_POST ?? [],
            'headers' => getallheaders() ?? [],
            'uri' => $_SERVER['REQUEST_URI'] ?? '',
        ];
    }

    /**
     * Get request data
     * @param string $key Optional key
     * @return mixed
     */
    protected function request($key = null)
    {
        if ($key === null) {
            return $this->request;
        }
        return $this->request[$key] ?? null;
    }

    /**
     * Get POST data
     * @param string $key Optional key
     * @param mixed $default Default value
     * @return mixed
     */
    protected function post($key = null, $default = null)
    {
        if ($key === null) {
            return $this->request['post'];
        }
        return $this->request['post'][$key] ?? $default;
    }

    /**
     * Get GET data
     * @param string $key Optional key
     * @param mixed $default Default value
     * @return mixed
     */
    protected function get($key = null, $default = null)
    {
        if ($key === null) {
            return $this->request['get'];
        }
        return $this->request['get'][$key] ?? $default;
    }

    /**
     * Validate required fields
     * @param array $fields
     * @param string $type 'post' atau 'get'
     * @return array Error messages jika ada
     */
    protected function validate($fields, $type = 'post')
    {
        $errors = [];
        $data = $type === 'post' ? $this->post() : $this->get();

        foreach ($fields as $field => $rules) {
            $value = $data[$field] ?? '';

            // Check required
            if (strpos($rules, 'required') !== false && empty($value)) {
                $errors[$field] = "{$field} harus diisi!";
            }

            // Check min length
            if (preg_match('/min:(\d+)/', $rules, $matches)) {
                if (strlen($value) < $matches[1]) {
                    $errors[$field] = "{$field} minimal {$matches[1]} karakter!";
                }
            }

            // Check max length
            if (preg_match('/max:(\d+)/', $rules, $matches)) {
                if (strlen($value) > $matches[1]) {
                    $errors[$field] = "{$field} maksimal {$matches[1]} karakter!";
                }
            }

            // Check email
            if (strpos($rules, 'email') !== false) {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "{$field} harus format email!";
                }
            }
        }

        return $errors;
    }

    /**
     * Render view dengan data
     * @param string $view Nama template
     * @param array $data
     * @return string
     */
    protected function render($view, $data = [])
    {
        $this->data = array_merge($this->data, $data);

        try {
            $template = new BaseTemplate($view);
            return $template->with($this->data)->render();
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }

    /**
     * Return JSON response
     * @param array $data
     * @param int $statusCode
     * @return void
     */
    protected function json($data = [], $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect ke URL lain
     * @param string $url
     * @return void
     */
    protected function redirect($url)
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Set flash message (untuk session)
     * @param string $type 'success', 'error', 'warning', 'info'
     * @param string $message
     * @return void
     */
    protected function flash($type, $message)
    {
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Get flash message
     * @param string $type Optional
     * @return mixed
     */
    protected function getFlash($type = null)
    {
        if ($type === null) {
            return $_SESSION['flash'] ?? [];
        }

        $message = $_SESSION['flash'][$type] ?? null;
        if ($message) {
            unset($_SESSION['flash'][$type]);
        }
        return $message;
    }

    /**
     * Log message untuk debugging
     * @param string $message
     * @param string $type 'info', 'error', 'warning'
     * @return void
     */
    protected function log($message, $type = 'info')
    {
        $timestamp = date('Y-m-d H:i:s');
        $logFile = STORAGE_PATH . '/logs/' . date('Y-m-d') . '.log';

        // Create logs folder jika belum ada
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0755, true);
        }

        $logMessage = "[{$timestamp}] [{$type}] {$message}\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
?>
