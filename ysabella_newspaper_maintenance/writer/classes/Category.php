<?php
require_once 'Database.php';

class Category extends Database {
    public function addCategory($name) {
        return $this->executeNonQuery(
            "INSERT INTO categories (category_name) VALUES (?)", [$name]
        );
    }
    public function editCategory($id, $name) {
        return $this->executeNonQuery(
            "UPDATE categories SET category_name = ? WHERE category_id = ?", [$name, $id]
        );
    }
    public function deleteCategory($id) {
        return $this->executeNonQuery(
            "DELETE FROM categories WHERE category_id = ?", [$id]
        );
    }


    //for navbar
    public function getAllCategories() {
        return $this->executeQuery("SELECT * FROM categories ORDER BY category_name ASC");
    }

  public function getCategory($category_id) {
        $sql = "SELECT category_name FROM categories WHERE category_id = ?";
        $row = $this->executeQuerySingle($sql, [$category_id]);
        return $row ? $row['category_name'] : 'Unknown';
    }
}


