<?php
require_once 'Database.php';

/**
 * Class for handling Category and Subcategory operations.
 */
class Category extends Database {

    /**
     * Adds a new category.
     */
    public function addCategory($name) {
        $sql = "INSERT INTO categories (name) VALUES (:name)";
        return $this->executeNonQuery($sql, ['name' => $name]);
    }

    /**
     * Adds a new subcategory under a specific category.
     */
    public function addSubcategory($category_id, $name) {
        $sql = "INSERT INTO subcategories (category_id, name) VALUES (:category_id, :name)";
        return $this->executeNonQuery($sql, [
            'category_id' => $category_id,
            'name' => $name
        ]);
    }

    /**
     * Deletes a category and its subcategories.
     */
    public function deleteCategory($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = :category_id";
        return $this->executeNonQuery($sql, ['category_id' => $category_id]);
    }

    /**
     * Deletes a subcategory.
     */
    public function deleteSubcategory($subcategory_id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = :subcategory_id";
        return $this->executeNonQuery($sql, ['subcategory_id' => $subcategory_id]);
    }

    /**
     * Retrieves all categories.
     */
    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves subcategories for a given category.
     */
    public function getSubcategories($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = :category_id ORDER BY name ASC";
        return $this->executeQuery($sql, ['category_id' => $category_id]);
    }
}
?>
