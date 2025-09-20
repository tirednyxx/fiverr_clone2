<?php
require_once 'Database.php';

/**
 * Class for handling Offer-related operations.
 */
class Offer extends Database {

    /**
     * Submits a new offer.
     */
    public function submitOffer($user_id, $proposal_id, $description) {
        $sql = "INSERT INTO offers (user_id, proposal_id, description, offer_date_added) VALUES (?, ?, ?, NOW())";
        return $this->executeNonQuery($sql, [$user_id, $proposal_id, $description]);
    }

    /**
     * Retrieves all offers made by a specific user.
     */
    public function getOffersByUserID($user_id) {
        $sql = "SELECT offers.*, users.username, users.contact_number 
                FROM offers 
                JOIN fiverr_clone_users AS users ON offers.user_id = users.user_id 
                WHERE offers.user_id = ? 
                ORDER BY offers.offer_date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Retrieves all offers submitted for a specific proposal.
     */
    public function getOffersByProposalID($proposal_id) {
        $sql = "SELECT offers.*, users.username, users.contact_number 
                FROM offers 
                JOIN fiverr_clone_users AS users ON offers.user_id = users.user_id 
                WHERE offers.proposal_id = ? 
                ORDER BY offers.offer_date_added DESC";
        return $this->executeQuery($sql, [$proposal_id]);
    }

    /**
     * Checks if a user has already submitted an offer for a proposal.
     */
    public function hasDuplicateOffer($user_id, $proposal_id) {
        $sql = "SELECT COUNT(*) FROM offers WHERE user_id = ? AND proposal_id = ?";
        $count = $this->executeQuerySingle($sql, [$user_id, $proposal_id]);
        return (int)array_values($count)[0] > 0;
    }

    /**
     * Deletes an offer.
     */
    public function deleteOffer($offer_id) {
        $sql = "DELETE FROM offers WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$offer_id]);
    }
}
?>
