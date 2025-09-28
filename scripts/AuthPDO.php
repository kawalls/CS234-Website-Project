<?php 

    class AuthPDO {
        private $pdo;

        function __construct() {
            try {

                $this->pdo = new PDO("mysql:host=localhost;port=8889;dbname=project", "root", "root");

                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }

        function register($username, $email, $password, $confirm, $admin = 0) {
            if ($password != $confirm) {
                return "Password do not match.";
            }

            try {
                
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $statement = $this->pdo->prepare("INSERT INTO registration (username, email, password) VALUES (?, ?, ?)");
                $statement->execute([$username, $email, $hash]);

                $uniqueID = $this->pdo->lastInsertId();

                $statement2 = $this->pdo->prepare("INSERT INTO permissions (user_id, admin, post) VALUES (?, ?, ?)");
                $statement2->execute([$uniqueID, $admin, 1]);

                return true;

            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $msg = $e->getMessage();

                    if (preg_match("/key.*username/", $e->getMessage())) {
                        return "Username is already taken.";
                    } 
                    else if (preg_match("/key.*email/", $e->getMessage()))  {
                        return "Email is already taken.";
                    }
                }
                return false;
            }
        }

        function login($username, $password) {
            $statement = $this->pdo->prepare("SELECT * FROM registration WHERE username = ?");
            $statement->execute([$username]);
            $user = $statement->fetch(PDO::FETCH_ASSOC);
            return $user && password_verify($password, $user['password']);
        }

        function add_content($username, $title, $content) {
            $statement = $this->pdo->prepare("SELECT * FROM registration WHERE username = ?");
            $statement->execute([$username]);
            $user = $statement->fetch(PDO::FETCH_ASSOC);
    
            $user_id = $user['id'];

            $date = date_format(date_create(), 'Y-m-d');
    
            $statement2 = $this->pdo->prepare("INSERT INTO content (user_id, title, message, created_at) VALUES (?, ?, ?, ?)");
            $statement2->execute([$user_id, $title, $content, $date]);

            return true;
        }

        function get_data($table) {
            $statement = $this->pdo->prepare("SELECT * FROM $table");
            $statement->execute();
            $contents = $statement->fetchAll(PDO::FETCH_ASSOC);
            return $contents;
        }

        function get_user($user_id) {
            $statement = $this->pdo->prepare("SELECT * FROM registration WHERE id = ?");
            $statement->execute([$user_id]);

            $items = $statement->fetch(PDO::FETCH_ASSOC);
            $username = $items['username'];

            return $username;
        }

        function get_id($username) {
            $statement = $this->pdo->prepare("SELECT * FROM registration WHERE username = ?");
            $statement->execute([$username]);

            $items = $statement->fetch(PDO::FETCH_ASSOC);
            $id = $items['id'];

            return $id;
        }

        function is_admin($user_id) {
            $statement = $this->pdo->prepare("SELECT * FROM permissions WHERE user_id = ?");
            $statement->execute([$user_id]);
            $items = $statement->fetch(PDO::FETCH_ASSOC);

            $bool = $items['admin'];

            return $bool;
        }

        function delete_content($content_id) {
            $statement = $this->pdo->prepare("DELETE FROM content WHERE content_id = ?");
            $statement->execute([$content_id]);

        }

        function delete_user($user_id) {

            $statement = $this->pdo->prepare("DELETE FROM content WHERE user_id = ?");
            $statement->execute([$user_id]);

            $statement2 = $this->pdo->prepare("DELETE FROM permissions WHERE user_id = ?");
            $statement2->execute([$user_id]);

            $statement3 = $this->pdo->prepare("DELETE FROM registration WHERE id = ?");
            $statement3->execute([$user_id]);

        }


    }

?>
