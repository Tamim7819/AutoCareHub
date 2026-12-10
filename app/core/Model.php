<?php
/** Base class for all models. Models contain database queries only. */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }
}
