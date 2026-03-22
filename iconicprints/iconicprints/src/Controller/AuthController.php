<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\UsersTable;
use Cake\Routing\Router;
use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;

class AuthController extends AppController
{
    private $_Users;

    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authentication.Authentication');
        $this->Authentication->allowUnauthenticated(['login', 'register', 'forgetPassword', 'resetPassword']);
        $this->_Users = $this->fetchTable('Users');
    }

    /**
     * Forgot Password – generate secure token, save, and send reset email
     */
    public function forgetPassword()
    {
        if ($this->request->is('post')) {
            $email = trim($this->request->getData('email'));

            $user = $this->_Users->find()
                ->where(['email' => $email])
                ->first();

            // Always show same message for security
            if (!$user) {
                $this->Flash->success('If the email exists, a reset link has been sent.');
                return;
            }

            // Generate a secure random token (64 chars)
            $user->nonce = bin2hex(random_bytes(32));
            $user->nonce_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $user->setDirty('nonce', true);
            $user->setDirty('nonce_expiry', true);

            if ($this->_Users->save($user, ['validate' => false, 'checkRules' => false])) {
                // Build full reset link
                $resetLink = Router::url([
                    'controller' => 'Auth',
                    'action' => 'resetPassword',
                    '?' => ['nonce' => $user->nonce]
                ], true);

                // Send reset email
                $mailer = new Mailer('default');
                $mailer->setEmailFormat('html')
                    ->setTo($user->email)
                    ->setSubject('Reset your IconicPrints account password')
                    ->viewBuilder()
                        ->setTemplate('reset_password')
                        ->setLayout('default');

                $mailer->setViewVars([
                    'first_name' => $user->first_name ?? '',
                    'last_name'  => $user->last_name ?? '',
                    'email'      => $user->email,
                    'nonce'      => $user->nonce,
                ]);

                $mailer->deliver();
            }

            $this->Flash->success('If the email exists, a reset link has been sent.');
        }
    }

    /**
     * Reset Password using token (?nonce=...)
     */
    public function resetPassword($token = null)
    {
        if (!$token) {
            $token = $this->request->getQuery('nonce');
        }

        // Prevent null-token crash
        if (empty($token)) {
            $this->Flash->error('Invalid password reset link — missing token.');
            return;
        }

        // Find user with valid nonce and expiry
        $user = $this->_Users->find()
            ->where([
                'nonce' => $token,
                'nonce_expiry >=' => date('Y-m-d H:i:s')
            ])
            ->first();

        if (!$user) {
            $this->Flash->error('This password reset link is invalid or has expired.');
            return;
        }

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $newPassword = $data['new_password'] ?? '';
            $confirmPassword = $data['confirm_password'] ?? '';

            if ($newPassword !== $confirmPassword) {
                $this->Flash->error('Passwords do not match.');
                return;
            }

            if (strlen($newPassword) < 8) {
                $this->Flash->error('Password must be at least 8 characters long.');
                return;
            }

            $user->password = $newPassword;
            $user->nonce = null;
            $user->nonce_expiry = null;

            if ($this->_Users->save($user)) {
                $this->Flash->success('Your password has been reset. Please log in.');
                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error('Unable to reset password. Please try again.');
        }

        $this->set(compact('token', 'user'));
    }

    /**
     * Register a new user
     */
    public function register()
    {
        $user = $this->_Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->_Users->patchEntity($user, $this->request->getData());

            if ($this->_Users->save($user)) {
                $this->Flash->success('You have been registered. Please log in.');
                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error('The user could not be registered. Please, try again.');
        }

        $this->set(compact('user'));
    }

    /**
     * Login
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $identity = $this->Authentication->getIdentity();
            $role = $identity->get('role');

            if ($role === 'admin') {
                return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
            } elseif ($role === 'customer') {
                return $this->redirect(['controller' => 'Customers', 'action' => 'dashboard']);
            }

            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error('Invalid email or password. Please try again.');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $this->Authentication->logout();
            $this->Flash->success('You have been logged out successfully.');
        }

        return $this->redirect(['action' => 'login']);
    }
}


























