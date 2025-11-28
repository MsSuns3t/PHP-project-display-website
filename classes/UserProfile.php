<?php
class UserProfile {
    protected $conn;
    protected $user_id;
    protected $bio;
    protected $profileImage;
    protected $website;

    // Constructor voor database connectie
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Getters en setters voor $user_id
    public function getUserId() {
        return $this->user_id;
    }

    public function setUserId($id) {
        $this->user_id = $id;
    }

    // Getters en setters voor $bio
    public function getBio() {
        return $this->bio;
    }

    public function setBio($bio) {
        $this->bio = $bio;
    }

    // Getters en setters voor $profileImage
    public function getProfileImage() {
        return $this->profileImage;
    }

    public function setProfileImage($profileImage) {
        $this->profileImage = $profileImage;
    }

    // Getters en setters voor $website
    public function getWebsite() {
        return $this->website;
    }

    public function setWebsite($website) {
        $this->website = $website;
    }

    // load() fuctie voor het laden van iemands profiel
    public function load() {
        // Query en prepared statement
        $stmt = $this->conn->prepare("
            SELECT bio, profileImage, website 
            FROM users 
            WHERE id = ?
        ");
        $stmt->bind_param(
            "i",
            $this->user_id
        );

        // Statement uitvoeren en error check
        if (!$stmt->execute()) {
            throw new Exception("Database fout: " . $stmt->error);
        }
        $result = $stmt->get_result();

        // gegevens uit database toewijzen aan object
        if ($row = $result->fetch_assoc()) {
            $this->bio = $row['bio'];
            $this->profileImage = $row['profileImage'];
            $this->website = $row['website'];
            return true;
        }
        return false;
    }

    // Extra helper voor gebruiksgemak in save_profile.php
    public function loadByUserId($user_id) {
        $this->user_id = $user_id;
        return $this->load();
    }

    // Save functie om wijzigingen aan het gebruikersprofiel op te slaan in de database
    public function save() {
        // user_id validatie
        if ($this->user_id === null) {
            throw new Exception("Kan profiel niet opslaan: geen user_id ingesteld.");
        }

        // Query en prepared statement 
        $stmt = $this->conn->prepare("
            UPDATE users 
            SET bio = ?, profileImage = ?, website = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "sssi",
            $this->bio,
            $this->profileImage,
            $this->website,
            $this->user_id
        );

        // Prepared statement uitvoeren en error check
        if (!$stmt->execute()) {
            throw new Exception("Database fout bij opslaan profiel: " . $stmt->error);
        }
    }

    // afbeelding gebruikersprofiel verwijderen
    public function deleteImage() {
        if ($this->profileImage && file_exists("assets/img/profile/" . $this->profileImage)) {
            unlink("assets/img/profile/" . $this->profileImage);
        }
        $this->profileImage = null;
    }
}
