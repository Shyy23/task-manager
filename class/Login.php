<?php
class Login
{

    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function login($email, $password)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(":email", $email);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verifikasi password
                if (password_verify($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['logged_in'] = true;
                    return true;
                }
            }
            return false;
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }

    public function register($email, $password)
    {
        try {
            $passwordHash = password_hash($password, true);
            $sql = "INSERT INTO users (email, password) VALUES (:email, :password)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':password', $passwordHash);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error PDO: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'System Error'
            ];
        }
    }

    public function logout()
    {
        $flash_message = 'Logout berhasil!';
        $flash_type = 'success';

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true); // Ganti kunci pintu
        }

        $_SESSION = []; // Bersihkan semua barang

        $_SESSION['flash_message'] = $flash_message; // Taruh pesan di meja resepsionis
        $_SESSION['flash_type'] = $flash_type;

        return true;
    }

    // Cek apakah user sudah login
    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
}
