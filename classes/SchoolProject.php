<?php
require_once 'Project.php';

class SchoolProject extends Project {

    // Veld subclass definiëren
    private $course;

    // Getter en setter voor $course 
    public function getCourse() {
        return $this->course;
    }

    public function setCourse($course) {
        $this->course = $course;
    }

    // Save functie voor project subclasse
    // Overwrites de save() van de parent class ivm extra variabele
    public function save() {
        // Query en prepared statement voor NIEUW project
        if ($this->getId() === null) {
            $stmt = $this->conn->prepare("
                INSERT INTO projects (user_id, title, description, category, date, image, extra_info)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            // De velden in de parent class zijn private dus moeten we deze velden
            // opnieuw definiëren zodat we ze kunnen gebruiken in de bind_param.
            $user_id = $this->getUserId();
            $title = $this->getTitle();
            $description = $this->getDescription();
            $category = $this->getCategory();
            $date = $this->getDate();
            $image = $this->getImage();
            $extra_info = "Course: " . $this->getCourse();

            $stmt->bind_param(
                "issssss",
                $user_id,
                $title,
                $description,
                $category,
                $date,
                $image,
                $extra_info
            );

            // Uitvoeren prepared statement en error check
            if (!$stmt->execute()) {
                throw new Exception("Database fout: " . $stmt->error);
            }

        } else {
            // Query en prepared statement voor BIJGEWERKT project
            $stmt = $this->conn->prepare("
                UPDATE projects 
                SET title=?, description=?, category=?, date=?, image=?, extra_info=? 
                WHERE id=?
            ");

            // De velden in de parent class zijn private dus moeten we deze velden
            // opnieuw definiëren zodat we ze kunnen gebruiken in de bind_param.
            $title = $this->getTitle();
            $description = $this->getDescription();
            $category = $this->getCategory();
            $date = $this->getDate();
            $image = $this->getImage();
            $extra_info = "Course: " . $this->getCourse();
            $id = $this->getId();

            $stmt->bind_param(
                "ssssssi",
                $title,
                $description,
                $category,
                $date,
                $image,
                $extra_info,
                $id
            );

            // Prepared statement uitvoeren en error check
            if (!$stmt->execute()) {
                throw new Exception("Database fout: " . $stmt->error);
            }
        }
    }

    // Reset functie, zet alle velden van object op null.
    public function reset() {
        parent::reset(); // roep reset() van de ouderklasse aan
        $this->course = null; // zet ook het extra veld van de subclass op
    }
}
