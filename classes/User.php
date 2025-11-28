<?php
class User {

    // Velden definiëren
    private $conn; // Database connectie
    private $id; // Id van de gebruiker
    private $username; // Gebruikersnaam
    private $passwordHash; // Ge-hasht wachtwoord
    private $email; // Email van de gebruiker
    private $role;

    // Constructor voor connectie met de database
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Getter voor $id
    public function getId() {
        return $this->id;
    }

    // Getter en setter voor $username
    public function setUsername($username) {
        $this->username = $username;
    }

    public function getUsername() {
        return $this->username;
    }

    // Setter voor $passwordHash met password-hashing
    public function setPassword($plainPassword) {
        $this->passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    }

    // Wachtwoord-verificatie
    public function verifyPassword($plainPassword) {
        return password_verify($plainPassword, $this->passwordHash);
    }

    // Setter voor $email met validatie
    public function setEmail($email) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)){
            $this->email = $email;
    } else {
        throw new Exception("Ongeldig e-mailadres");
    }
    }

    // Getter voor $email
    public function getEmail() {
        return $this->email;
    }

    // Getter en setter voor $role
    public function getRole() {
        return $this->role;
    }

    public function setRole($role) {
    $this->role = $role;
    }

    // Save functie om de database te updaten wanneer er een-
    // nieuw account wordt aangemaakt of er een account wordt aangepast.
    public function save() {
        if($this->id === null) {
            $this->role = "Student"; // zet student als standaard-rol

            // Query en prepared statement voor NIEUW account
            $stmt = $this->conn->prepare("
            INSERT INTO users (username, password, email, role)
            VALUES (?,?,?,?)
            ");
            $stmt->bind_param("ssss", $this->username, $this->passwordHash, $this->email, $this->role);

            // Prepared statement uitvoeren en error check
            if(!$stmt->execute()) {
            throw new Exception("Database fout: " . $stmt->error);
            }
            
            // Id uit query ophalen en toewijzen aan object (onnodig?)
            $this->id = $this->conn->insert_id;
        }
        else {
            // Query en prepared statement voor BIJGEWERKT account
            $stmt = $this->conn->prepare("UPDATE users SET username=?, password=?, email=?, role=? WHERE id=?");
            $stmt->bind_param("ssssi", $this->username, $this->passwordHash, $this->email, $this->role, $this->id);
            $stmt->execute();

            // Uitvoeren prepared statement en error check
            if ($stmt->error) {
               throw new Exception("Database fout: " . $stmt->error);
            }
        }
    }

//  Laad gebruikersinfo gebaseerd op id
    public function loadById($id) {
        // Query en prepared statement
        $stmt = $this->conn->prepare("
        SELECT id, username, password, email, role
        FROM users
        WHERE id=?
        ");
        $stmt->bind_param("i", $id);

        if(!$stmt->execute()) {
        throw new Exception("Database fout: " . $stmt->error);
        }

        // Haalt de resultaten van de prepared statement op en slaat deze op
        $result = $stmt->get_result();

        // Wijst de corresponderende waarden uit de database toe aan het object
        if($row = $result->fetch_assoc()) {
            $this->id = $row['id'];
            $this->username = $row['username'];
            $this->passwordHash = $row['password'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            return true;
        }
        return false;
    }

//  laad gebruikersinfo gebaseerd op username
    public function loadByUsername($username) {
        // Query en prepared statement
        $stmt = $this->conn->prepare("
        SELECT id, username, password, email, role
        FROM users
        WHERE username=?
        ");
        $stmt->bind_param("s", $username);

        // Prepared statement uitvoeren en error check
        if(!$stmt->execute()) {
        throw new Exception("Database fout: " . $stmt->error);
        }

        // Haalt de resultaten van de prepared statement op en slaat deze op            
        $result = $stmt->get_result();

        // Wijst de corresponderende waarden uit de database toe aan het object
        if($row = $result->fetch_assoc()){
            $this->id = $row['id'];
            $this->username = $row['username'];
            $this->passwordHash = $row['password'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            return true;
        }
        return false;
    }

//  delete functie om accounts te verwijderen
    public function delete(){
        // Query en prepared statements
        if($this->id !== null) {
            $stmt = $this->conn->prepare("
            DELETE FROM users
            WHERE id=?
            ");
            $stmt->bind_param("i", $this->id);
            $stmt->execute();

            // Prepared statement uitvoeren en error check
            if($stmt->error) {
                throw new Exception("Database fout: " . $stmt->error);
            }

            $this->username = null;
            $this->passwordHash = null;
            $this->email = null;
            $this->role = null;
            $this->id = null;
        }
    }
}