<?php
/**
 * Authentication Class for BreatheWise
 * Handles user login, registration, and session management
 */

require_once '../database/config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Authenticate user login
     */
    public function login($email, $password) {
        try {
            // Get user by email
            $user = $this->db->fetchOne(
                "SELECT * FROM accounts WHERE email = ? AND is_active = 1",
                [$email]
            );
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }
            
            // Verify password
            if (!password_verify($password, $user['password_hash'])) {
                // Log failed attempt
                $this->logLoginAttempt($email, $_SERVER['REMOTE_ADDR'] ?? 'unknown', false);
                
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }
            
            // Update last login
            $this->db->query(
                "UPDATE accounts SET last_login = NOW() WHERE id = ?",
                [$user['id']]
            );
            
            // Log successful attempt
            $this->logLoginAttempt($email, $_SERVER['REMOTE_ADDR'] ?? 'unknown', true);
            
            // Create session
            $sessionToken = $this->createSession($user['id']);
            
            // Return user data (without password)
            unset($user['password_hash']);
            $user['session_token'] = $sessionToken;
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => $user
            ];
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during login'
            ];
        }
    }
    
    /**
     * Register new user
     */
    public function register($userData) {
        try {
            // Check if email already exists
            $existingUser = $this->db->fetchOne(
                "SELECT id FROM accounts WHERE email = ?",
                [$userData['email']]
            );
            
            if ($existingUser) {
                return [
                    'success' => false,
                    'message' => 'Email already registered'
                ];
            }
            
            // Hash password
            $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);
            
            // Insert new user
            $this->db->query(
                "INSERT INTO accounts (username, email, password_hash, role, first_name, last_name) VALUES (?, ?, ?, ?, ?, ?)",
                [
                    $userData['username'],
                    $userData['email'],
                    $passwordHash,
                    $userData['role'] ?? 'user',
                    $userData['first_name'],
                    $userData['last_name']
                ]
            );
            
            return [
                'success' => true,
                'message' => 'Registration successful'
            ];
            
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during registration'
            ];
        }
    }
    
    /**
     * Create user session
     */
    private function createSession($userId) {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        $this->db->query(
            "INSERT INTO user_sessions (user_id, session_token, expires_at) VALUES (?, ?, ?)",
            [$userId, $token, $expiresAt]
        );
        
        return $token;
    }
    
    /**
     * Validate session token
     */
    public function validateSession($token) {
        try {
            $session = $this->db->fetchOne(
                "SELECT us.*, a.* FROM user_sessions us 
                 JOIN accounts a ON us.user_id = a.id 
                 WHERE us.session_token = ? AND us.expires_at > NOW()",
                [$token]
            );
            
            if ($session) {
                unset($session['password_hash']);
                return $session;
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Session validation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Log login attempt
     */
    private function logLoginAttempt($email, $ipAddress, $success) {
        try {
            $this->db->query(
                "INSERT INTO login_attempts (email, ip_address, success) VALUES (?, ?, ?)",
                [$email, $ipAddress, $success ? 1 : 0]
            );
        } catch (Exception $e) {
            error_log("Failed to log login attempt: " . $e->getMessage());
        }
    }
    
    /**
     * Logout user
     */
    public function logout($token) {
        try {
            $this->db->query(
                "DELETE FROM user_sessions WHERE session_token = ?",
                [$token]
            );
            
            return [
                'success' => true,
                'message' => 'Logout successful'
            ];
            
        } catch (Exception $e) {
            error_log("Logout error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during logout'
            ];
        }
    }
}
?>
