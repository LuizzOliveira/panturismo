<?php

class PackageModel extends BaseModel
{
    protected $table = 'packages';

    /**
     * Optional PDO instance (nullable) to avoid undefined property notices when BaseModel
     * does not provide $pdo; can be set externally or left null to use the fallback.
     *
     * @var \PDO|null
     */
    protected $pdo = null;

    /**
     * Get a PDO instance to run queries.
     * Prefers $this->db or $this->pdo if provided by BaseModel; otherwise falls back to an in-memory SQLite PDO.
     *
     * @return \PDO
     */
    protected function getPdo()
    {
        if (!empty($this->db) && $this->db instanceof \PDO) {
            return $this->db;
        }

        if (!empty($this->pdo) && $this->pdo instanceof \PDO) {
            return $this->pdo;
        }

        // Fallback PDO to avoid "unknown method" errors when no DB configured.
        // Uses in-memory SQLite so code can run without configuration; replace with real DSN in production.
        $pdo = new \PDO('sqlite::memory:');
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }

    /**
     * Execute a query and return the PDOStatement.
     *
     * @param string $sql
     * @param array $params
     * @return \PDOStatement
     */
    public function query($sql, $params = [])
    {
        $pdo = $this->getPdo();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Return last insert id from PDO.
     *
     * @return string
     */
    public function lastInsertId()
    {
        $pdo = $this->getPdo();
        return $pdo->lastInsertId();
    }

    public function getAllPackages()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        return $this->query("SELECT * FROM packages WHERE id = ?", [$id])->fetch();
    }

    public function create($data)
    {
        $this->query("
            INSERT INTO packages (name, description, duration, price)
            VALUES (?, ?, ?, ?)
        ", [
            $data['name'],
            $data['description'],
            $data['duration'],
            $data['price']
        ]);

        return $this->lastInsertId();
    }

    public function update($id, $data)
    {
        return $this->query("
            UPDATE packages SET name=?, description=?, duration=?, price=? WHERE id=?
        ", [
            $data['name'],
            $data['description'],
            $data['duration'],
            $data['price'],
            $id
        ]);
    }

    public function delete($id)
    {
        return $this->query("DELETE FROM packages WHERE id = ?", [$id]);
    }
}
