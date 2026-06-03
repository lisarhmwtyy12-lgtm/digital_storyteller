<?php
/**
 * ========================================
 * BASE MODEL CLASS
 * ========================================
 * 
 * Parent class untuk semua model
 * Berisi method-method umum yang digunakan oleh semua model
 * 
 * Konsep OOP:
 * - Inheritance (turunan dari class ini)
 * - Encapsulation (property private/protected)
 * - Abstraction (abstract method untuk override)
 * 
 * Usage:
 * class Story extends BaseModel { ... }
 */

abstract class BaseModel
{
    /**
     * Database connection (akan ditambah nanti)
     * @var PDO
     */
    protected $db;

    /**
     * Nama table di database
     * @var string
     */
    protected $table;

    /**
     * Primary key
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Timestamp columns
     * @var bool
     */
    protected $timestamps = true;

    /**
     * Data attributes model
     * @var array
     */
    protected $attributes = [];

    /**
     * Constructor
     * @param PDO $db Database connection
     */
    public function __construct($db = null)
    {
        $this->db = $db;
    }

    /**
     * Set attribute value
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function __set($key, $value)
    {
        $this->attributes[$key] = $value;
    }

    /**
     * Get attribute value
     * @param string $key
     * @return mixed
     */
    public function __get($key)
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Convert model to array
     * @return array
     */
    public function toArray()
    {
        return $this->attributes;
    }

    /**
     * Convert model to JSON
     * @return string
     */
    public function toJson()
    {
        return json_encode($this->attributes);
    }

    /**
     * Magic method untuk debug
     * @return string
     */
    public function __toString()
    {
        return json_encode($this->attributes, JSON_PRETTY_PRINT);
    }

    // TODO: Tambahkan method lainnya nanti
    // - save()
    // - delete()
    // - find()
    // - findAll()
    // - update()
    // dll
}
?>
