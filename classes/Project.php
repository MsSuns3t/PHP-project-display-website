<?php 
class Project {

    // velden definiëren
    protected $id; // id van project
    private $user_id; // id van de maker van het project
    private $title; // titel van het project
    private $description; // beschrijving van het project
    private $category; // categorie van project e.g. Freelance/School
    private $date; // datum dat het project is aangemaakt
    private $image; // preview image van het project
    protected $conn; // database connectie, Protected i.v.m. gebruik in subclass

    // Constructor voor database connectie
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Getter voor $id van object
    public function getId() {
        return $this->id;
    }

    // Getter en setter voor $user_id van object
    public function getUserId() {
        return $this->user_id;
    }

    public function setUserId($user_id) {
        $this->user_id = $user_id;
    }

    // Getter en setter voor $title van object
    public function getTitle() {
        return $this->title;
    }


    public function setTitle($title) {
        $this->title = $title;
    }

    // Getter en setter voor $description van object
    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    // Getter en setter voor $category van object
    public function getCategory() {
        return $this->category;
    }

    public function setCategory($category) {
        $this->category = $category;
    }

    // Getter en setter voor $date van object 
    public function getDate() {
        return $this->date;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    // Getter en setter voor $image van object
    public function getImage() {
        return $this->image;
    }

    public function setImage($image) {
        $this->image = $image;
    }

    // Save functie om de database te updaten wanneer iemand een nieuw project aanmaakt-
    // of een project bijwerkt.
    public function save() {
        // query en prepared statement voor NIEUW project
        if($this->id === null) {
            $stmt = $this->conn->prepare("
            INSERT INTO projects (user_id, title, description, category, date, image)
            VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("isssss",
            $this->user_id, 
            $this->title,
            $this->description,
            $this->category,
            $this->date,
            $this->image
            );

            // uitvoeren prepared statement en error check
            if(!$stmt->execute()) {
                throw new Exception("Database fout: " . $stmt->error);
            }
            
            // id uit query ophalen en toewijzen aan object (onnodig?)
            $this->id = $this->conn->insert_id;
        } else {
        // query en prepared statement voor BIJGEWERKT project
            $stmt = $this->conn->prepare("
            UPDATE projects 
            SET title=?, description=?, category=?, date=?, image=? WHERE id=?
            ");
            $stmt->bind_param("sssssi",
            $this->title,
            $this->description,
            $this->category,
            $this->date,
            $this->image,
            $this->id);
        
            // Uitvoeren prepared statement en error check
            if(!$stmt->execute()) {
                throw new Exception("Database fout: " . $stmt->error);
            }
        }
    }

    // Project laden d.m.v. $id
    public function loadById($id) {
        // Query en prepared statement
        $stmt = $this->conn->prepare("
        SELECT *
        FROM projects
        WHERE id=?
        ");
        $stmt->bind_param("i", $id);

        // Uitvoeren prepared statement en error check
        if(!$stmt->execute()) {
            throw new Exception("Database fout: " . $stmt->error);
        }
        $result = $stmt->get_result();

        // Gegevens uit database toewijzen aan object
        if ($row = $result->fetch_assoc()) {
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->category = $row['category'];
            $this->date = $row['date'];
            $this->image = $row['image'];
            return true;
        }
        return false;
    }

    // delete functie om projecten te verwijderen
    public function delete() {
        // Query en prepared statement
        if($this->id !== null) {
            $stmt = $this->conn->prepare("DELETE FROM projects WHERE id=?");
            $stmt->bind_param("i", $this->id);

            // prepared statement uitvoeren en error check
            if(!$stmt->execute()){
                throw new Exception("Database fout: " . $stmt->error);
            }
            // Reset functie aanroepen om alle info in object te resetten nadat het
            // project verwijderd is uit de database.
            $this->reset(); 
        }
    }

    // Reset functie, zet alle velden van object op null.
    public function reset() {
        $this->id = null;
        $this->user_id = null;
        $this->title = null;
        $this->description = null;
        $this->category = null;
        $this->date = null;
        $this->image = null;
    }
}