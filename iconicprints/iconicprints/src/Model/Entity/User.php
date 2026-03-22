<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

class User extends Entity
{
    /**
     * Fields that can be mass-assigned or directly modified via the ORM.
     */
    protected array $_accessible = [
        'email' => true,
        'password' => true,
        'name' => true,
        'role' => true,
        'created' => true,
        'modified' => true,
        'nonce' => true,         
        'nonce_expiry' => true,   
    ];

    /**
     * Fields hidden from JSON and array outputs.
     */
    protected array $_hidden = ['password'];

    /**
     * Automatically hash passwords when they are set.
     */
    protected function _setPassword(?string $password): ?string
    {
        if (empty($password)) {
            // keep the original hash if no new password provided
            return $this->getOriginal('password');
        }

        return (new DefaultPasswordHasher())->hash($password);
    }
}





