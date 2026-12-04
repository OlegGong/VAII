<?php

namespace App\Controllers;

use App\Configuration;
use App\Auth\UserIdentity;
use Exception;
use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;
use PDOException;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, administrators are redirected to the dashboard and users
     * to the public home page.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        if ($request->isPost()) {
            $username = $request->post('username');
            $password = $request->post('password');
            $logged = \is_string($username) && \is_string($password)
                && $this->app->getAuthenticator()->login($username, $password);
            if ($logged) {
                $identity = $this->app->getAppUser()->getIdentity();
                return $this->redirect($identity instanceof UserIdentity && $identity->getRole() === 'admin'
                    ? $this->url('admin.index')
                    : $this->url('home.index'));
            }
        }

        $message = $logged === false ? 'Nesprávne prihlasovacie meno alebo heslo.' : null;
        return $this->html(compact('message'));
    }

    public function register(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $username = $request->post('username');
            $password = $request->post('password');
            $passwordConfirmation = $request->post('password_confirmation');

            if (!\is_string($username) || !\is_string($password) || !\is_string($passwordConfirmation)) {
                $message = 'Vyplňte všetky polia.';
            } elseif (!\preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
                $message = 'Meno musí mať 3 až 30 znakov (písmená, čísla, bodka, pomlčka alebo podčiarkovník).';
            } elseif (\strlen($password) < 10) {
                $message = 'Heslo musí mať aspoň 10 znakov.';
            } elseif ($password !== $passwordConfirmation) {
                $message = 'Zadané heslá sa nezhodujú.';
            } else {
                try {
                    $statement = Connection::getInstance()->prepare(
                        "INSERT INTO users (username, password_hash, `role`) VALUES (?, ?, 'user')"
                    );
                    $statement->execute([$username, \password_hash($password, PASSWORD_DEFAULT)]);
                    return $this->redirect(Configuration::LOGIN_URL);
                } catch (PDOException $exception) {
                    if ($exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    $message = 'Používateľské meno už existuje.';
                }
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.index'));
        }
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }
}
