<?php

require_once "Model.php";

class User extends Model
{
    private $id, $full_name, $email, $password, $phone, $role;

    public function login($email, $password)
    {
        $user = "SELECT users.id, 
                full_name, email, phone,
                password,
                role_name as role
                FROM users
                JOIN user_role
                ON user_role.user_id=users.id
                JOIN roles
                ON user_role.role_id=roles.id
                WHERE users.email='$email'";
        $connect = $this->connect();
        $query = $connect->query($user);

        $data = $query->fetchAll(PDO::FETCH_CLASS, 'User');
        session_start();

        if (count($data) == 0) {
            $_SESSION['email'] = $email;
            $_SESSION['ERROR'] = "Email not registered!";
            return header('Location: /auth');
        }

        if (!password_verify($password, $data[0]->password)) {
            $_SESSION['ERROR'] = "Wrong password!";
            $_SESSION['email'] = $email;
            return header('Location: /auth');
        }

        $_SESSION["is_login"] = true;
        $_SESSION["id"] = $data[0]->id;
        $_SESSION["full_name"] = $data[0]->full_name;
        $_SESSION["email"] = $data[0]->email;
        $_SESSION["role"] = $data[0]->role;
        $_SESSION["phone"] = $data[0]->phone;

        return header('Location: /dashboard');
    }

    public function register(
        $password,
        $full_name,
        $phone,
        $email,
        $role
    ) 
    {
        try 
        {
            
            $checkEmail = "SELECT id FROM users WHERE email = ?";
            $connect = $this->connect();
            $stmt = $connect->prepare($checkEmail);
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) 
            {
                session_start();
                $_SESSION['ERROR'] = "Email already registered!";
                header('Location: /create-member');
                exit;
            }
    
            
            $connect->beginTransaction();
    
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $userQuery = "INSERT INTO users(full_name, email, password, phone) VALUES(?, ?, ?, ?)";
            $stmt = $connect->prepare($userQuery);
            $stmt->execute([$full_name, $email, $hashed_password, $phone]);
            
           
            $user_id = $connect->lastInsertId();
    
            
            $checkRole = "SELECT id FROM user_role WHERE user_id = ? AND role_id = ?";
            $stmt = $connect->prepare($checkRole);
            $stmt->execute([$user_id, $role]);
            
            if (!$stmt->fetch()) 
            {
               
                $roleQuery = "INSERT INTO user_role(user_id, role_id) VALUES(?, ?)";
                $stmt = $connect->prepare($roleQuery);
                $stmt->execute([$user_id, $role]);
            } else 
            {
               
                $updateRole = "UPDATE user_role SET role_id = ? WHERE user_id = ?";
                $stmt = $connect->prepare($updateRole);
                $stmt->execute([$role, $user_id]);
            }
    
            $connect->commit();
    
            session_start();
            $_SESSION['success'] = "Create member success!";
            header('Location: /create-member');
            
        } catch (PDOException $e) 
        {
            // Rollback transaction on error
            if (isset($connect) && $connect->inTransaction()) 
            {
                $connect->rollBack();
            }
            
            session_start();
            
            // Check for duplicate entry error specifically
            if ($e->getCode() == 23000) 
            {
                $_SESSION['ERROR'] = "This user already has a role assigned. Please update instead of creating new.";
            } else 
            {
                $_SESSION['ERROR'] = "Registration failed: " . $e->getMessage();
            }
            
            header('Location: /create-member');
        } catch (Exception $e) 
        {
            if (isset($connect) && $connect->inTransaction()) 
            {
                $connect->rollBack();
            }
            
            session_start();
            $_SESSION['ERROR'] = "An error occurred during registration.";
            header('Location: /create-member');
        }
    }
}    