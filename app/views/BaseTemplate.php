<?php
/**
 * ========================================
 * BASE TEMPLATE CLASS
 * ========================================
 * 
 * Kelas untuk merender template HTML
 * Digunakan untuk memisahkan logic dari view
 * 
 * Usage:
 * $template = new BaseTemplate('header');
 * echo $template->render(['title' => 'My Title']);
 */

class BaseTemplate
{
    /**
     * Path ke folder views
     * @var string
     */
    protected $viewPath;

    /**
     * Nama file template (tanpa .php)
     * @var string
     */
    protected $template;

    /**
     * Data untuk di-pass ke template
     * @var array
     */
    protected $data = [];

    /**
     * Constructor
     * @param string $template Nama template file
     */
    public function __construct($template)
    {
        $this->viewPath = __DIR__;
        $this->template = $template;
    }

    /**
     * Set data yang akan digunakan di template
     * @param array $data
     * @return $this
     */
    public function with($data = [])
    {
        $this->data = array_merge($this->data, $data);
        return $this;
    }

    /**
     * Render template dengan data
     * @return string HTML output
     */
    public function render()
    {
        // Extract array jadi variable (misal $data['title'] jadi $title)
        extract($this->data);

        // Start output buffering
        ob_start();

        // Include template file
        $filePath = $this->viewPath . '/' . $this->template . '.php';
        if (file_exists($filePath)) {
            include $filePath;
        } else {
            throw new Exception("Template tidak ditemukan: {$filePath}");
        }

        // Get buffered output
        $output = ob_get_clean();

        return $output;
    }

    /**
     * Magic method untuk echo langsung
     * @return string
     */
    public function __toString()
    {
        return $this->render();
    }
}
?>
