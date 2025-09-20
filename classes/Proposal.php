<?php
require_once 'Database.php';

/**
 * Class for handling Proposal-related operations.
 */
class Proposal extends Database {

    /**
     * Inserts a new proposal into the database.
     */
    public function insertProposal($user_id, $description, $min_price, $max_price, $image) {
        $sql = "INSERT INTO proposals (user_id, description, min_price, max_price, image, proposals_date_added) 
                VALUES (:user_id, :description, :min_price, :max_price, :image, NOW())";
        return $this->executeNonQuery($sql, [
            'user_id' => $user_id,
            'description' => $description,
            'min_price' => $min_price,
            'max_price' => $max_price,
            'image' => $image
        ]);
    }

    /**
     * Retrieves all proposals.
     */
    public function getProposals() {
        $sql = "SELECT proposals.*, users.username 
                FROM proposals 
                JOIN fiverr_clone_users AS users ON proposals.user_id = users.user_id 
                ORDER BY proposals.proposals_date_added DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves proposals submitted by a specific user.
     */
    public function getProposalsByUserID($user_id) {
        $sql = "SELECT proposals.*, users.username 
                FROM proposals 
                JOIN fiverr_clone_users AS users ON proposals.user_id = users.user_id 
                WHERE proposals.user_id = :user_id 
                ORDER BY proposals.proposals_date_added DESC";
        return $this->executeQuery($sql, ['user_id' => $user_id]);
    }

    /**
     * Retrieves a single proposal by its ID.
     */
    public function getProposalByID($proposal_id) {
        $sql = "SELECT * FROM proposals WHERE proposal_id = :proposal_id";
        return $this->executeQuerySingle($sql, ['proposal_id' => $proposal_id]);
    }

    /**
     * Deletes a proposal.
     */
    public function deleteProposal($proposal_id) {
        $sql = "DELETE FROM proposals WHERE proposal_id = :proposal_id";
        return $this->executeNonQuery($sql, ['proposal_id' => $proposal_id]);
    }

    public function createProposal($description, $user_id, $category_id, $subcategory_id) {
  $sql = "INSERT INTO proposals (description, user_id, category_id, subcategory_id) VALUES (:description, :user_id, :category_id, :subcategory_id)";
  return $this->executeNonQuery($sql, [
    'description' => $description,
    'user_id' => $user_id,
    'category_id' => $category_id,
    'subcategory_id' => $subcategory_id
  ]);
}


    /**
     * Assigns a category and optional subcategory to a proposal.
     */
    public function assignCategory($proposal_id, $category_id, $subcategory_id = null) {
        $sql = "REPLACE INTO proposal_categories (proposal_id, category_id, subcategory_id) 
                VALUES (:proposal_id, :category_id, :subcategory_id)";
        return $this->executeNonQuery($sql, [
            'proposal_id' => $proposal_id,
            'category_id' => $category_id,
            'subcategory_id' => $subcategory_id
        ]);
    }

    /**
     * Retrieves assigned categories and subcategories for a proposal.
     */
    public function getAssignedCategories($proposal_id) {
        $sql = "
            SELECT c.name AS category_name, s.name AS subcategory_name
            FROM proposal_categories pc
            JOIN categories c ON pc.category_id = c.category_id
            LEFT JOIN subcategories s ON pc.subcategory_id = s.subcategory_id
            WHERE pc.proposal_id = :proposal_id
        ";
        return $this->executeQuery($sql, ['proposal_id' => $proposal_id]);
    }
}
?>
