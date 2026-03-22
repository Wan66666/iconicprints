<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Product extends Entity
{
    
    protected  array $_accessible = [
        'name' => true,
        'slug' => true,
        'description' => true,
        'size' => true,
        'material' => true,
        'price_cents' => true,
        'is_active' => true,
        'image_url' => true,
        'created' => true,
        'modified' => true,
        'categories' => true, 
    ];
}
