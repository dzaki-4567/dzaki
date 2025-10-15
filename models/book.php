<?php

require_once "Model.php";

class Book extends Model
{
    private $id, $title, $author, $year, $qty, $categor_id, $table_name = "books";

    public function getData()
    {
        $query = $this->connect();
        $sql = "SELECT 
                books.*, 
                categories.category_name 
                FROM $this->table_name 
                JOIN categories ON books.category_id = categories.id";
        $data = $query->query($sql)->fetchAll();
        return $data;
    }

    public function getById($id)
    {
        $query = $this->connect();
        $sql = "SELECT 
                books.*, 
                categories.category_name 
                FROM $this->table_name 
                JOIN categories ON books.category_id = categories.id 
                WHERE books.id = ?";
        $stmt = $query->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store($data)
    {
        try {
            $query = $this->connect();
            $sql = "INSERT INTO $this->table_name (title, author, year, qty, category_id) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $query->prepare($sql);
            $stmt->execute([
                $data['title'],
                $data['author'],
                $data['year'],
                $data['qty'],
                $data['category_id']
            ]);
            return true;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public function update($id, $data)
    {
        try {
            $query = $this->connect();
            $sql = "UPDATE $this->table_name 
                    SET title = ?, author = ?, year = ?, qty = ?, category_id = ? 
                    WHERE id = ?";
            $stmt = $query->prepare($sql);
            $stmt->execute([
                $data['title'],
                $data['author'],
                $data['year'],
                $data['qty'],
                $data['category_id'],
                $id
            ]);
            return true;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public function destroy($id)
    {
        try {
            $query = $this->connect();
            $sql = "DELETE FROM $this->table_name WHERE id = ?";
            $stmt = $query->prepare($sql);
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}