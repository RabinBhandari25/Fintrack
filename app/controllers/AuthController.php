<?php 

/***
 * 
 * Cookie, session, csrf_token
 * 
 * server saves the session information in its file
 * what is session?
 * session is the information that prevents authentication for every request
 * session stores , crsf_token, userID and more, and sessionID identifies the session
 * say there is a user named Rabin
 * Rabin logs in through two device, latop and mobile
 * then two session will be created with different sessionID
 * 
 * when a brower sends a request it also sends a cookie
 * cookie is a small text value, usaully the sesssionID, and not the whole profile
 * it can also contain preferences like language, theme and more
 * 
 * so when logged in and we send a request to the brower
 * it will send a sessionID,
 * using sessionID, we identify the session which may be authenticated
 * and inside the session there is csrf_token,
 * webpage when submitting a form also sends a csrf_token, which validates
 * the token is coming from valid webpage
 * 
 */
require_once __DIR__ . "/../models/Users.php";
require_once __DIR__ . "/../../services/OTPService.php";
require_once __DIR__ . '/../core/Session.php';

class AuthController{

public function showRegister(
    array $errors = [],
    array $old = [] ): void {

    /**
     * we need this method to display any error during account creation
     */

    $success = $_SESSION['registration_success'] ?? false;
    unset($_SESSION['registration_success']);
    // emptying the sucess result

    require __DIR__ . '/../view/register_new_user.php';
}

public function register(): void{   

        $first_name = trim($this->input('first_name'));
        $last_name = trim($this->input('last_name'));
        $email = strtolower(trim($this->input('email')));
        $password = $this->input('password');
        $confirm_password = $this->input('confirm_password');

        $old = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email
        ];

        $errors = [];

        if (
            $first_name === '' ||
            $last_name === '' ||
            strlen($first_name) > 100 ||
            strlen($last_name) > 100
        ) {
            $errors[] = 'Enter valid first and last names.';
        }

        if (
            strlen($email) > 254 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        if (
            strlen($password) < 8 ||
            strlen($password) > 72
        ) {
            $errors[] =
                'Password must be 8 to 72 character long.';
        }

        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }

        if ($errors !== []) {
            $this->showRegister($errors, $old);
            return;
        }

        try {
            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $userID = Users::create(
                $first_name,
                $last_name,
                $email,
                $passwordHash
            );


        } catch (PDOException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                $this->showRegister(
                    ['This email is already registered.'],
                    $old
                );
                return;
            }

            error_log($e->getMessage());
            http_response_code(500);

            $this->showRegister(
                ['Unable to create your account right now.'],
                $old
            );
            return;

        } catch (Throwable $e) {

            error_log($e->getMessage());
            http_response_code(500);

            $this->showRegister(
                ['Unable to create your account right now.'],
                $old
            );
            return;
        }
        
        session_regenerate_id(true);
        $_SESSION['pending_email'] = $email;
        $_SESSION['pending_user_id'] = $userID;

        unset(
            $_SESSION['csrf_token'],
            $_SESSION['registration_success'],
            $_SESSION['otp'],
            $_SESSION['otp_expires_at'],
            $_SESSION['otp_attempts']
        );

        $_SESSION['pending_email'] = $email;
        $_SESSION['pending_user_id'] = $userID;


        try {
            
            OTPService::send();
            header('Location: /Fintrack/app/view/verify.php', true, 303);
            exit;

        } catch (Throwable $e) {

            unset(
                $_SESSION['otp'],
                $_SESSION['otp_expires_at'],
                $_SESSION['otp_attempts']
            );

            error_log('OTP delivery failed.');
            http_response_code(503);
            echo "Account created, but OTP delivery failed.";

            return;
        }
    }

    private function input(string $key): string
    {
        return isset($_POST[$key]) &&
               is_string($_POST[$key])
            ? $_POST[$key]
            : '';
    }

    public function login(): void{
        $email = strtolower(trim($this->input('email')));
        $password = $this->input('password');

        $user = Users::findByEmail($email);
        if (
            $user &&
            password_verify($password, $user['password_hash']) &&
            !empty($user['email_verified_at'])
        ) {
            session_regenerate_id(true);

            $userId = (int) $user['user_id'];
            $_SESSION = [
                'user_id' => $userId,
                'csrf_token' => bin2hex(random_bytes(32))
            ];

            if (isset($_POST['remember_me'])) {
                Session::rememberMe($userId);
            }

            header(
                'Location: /Fintrack/app/view/dashboard.php',
                true,
                303
            );
            exit;
        }
            $error = "Invalid credentials or unverified account.";
            require __DIR__ . '/../view/login.php';
    }
}

?>
