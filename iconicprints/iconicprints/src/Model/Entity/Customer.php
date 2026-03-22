<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Customer extends Entity
{
    // Allow mass assignment for all fields except 'id'
    protected $_accessible = [
        '*' => true,
        'id' => false,
    ];

    // Hide sensitive fields like password
    protected $_hidden = [
        'password',
    ];
}




