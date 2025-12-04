<?php

class PackageIncludeModel extends BaseModel
{
    protected $table = 'package_includes';

    protected function query($sql, $params = [])
    {
        // Use a PDO instance if available on the model ($this->db or $this->pdo)
        if (isset($this->db) && $this->db instanceof \PDO) {
            $pdo = $this->db;
        } elseif (isset($this->pdo) && $this->pdo instanceof \PDO) {
            $pdo = $this->pdo;
        } else {
            throw new \BadMethodCallException('No PDO instance ($this->db or $this->pdo) available to execute queries. Configure a DB connection in BaseModel or override query() in this model.');
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getByPackage($id)
    {
        return $this->query("
            SELECT * FROM package_includes WHERE package_id = ?
        ", [$id])->fetchAll();
    }

    public function create($packageId, $item)
    {
        return $this->query("
            INSERT INTO package_includes (package_id, item)
            VALUES (?, ?)
        ", [$packageId, $item]);
    }

    public function deleteByPackage($id)
    {
        return $this->query("DELETE FROM package_includes WHERE package_id = ?", [$id]);
    }
}
