<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class ProductImage extends Entity
{
    protected array $_accessible = [
        'product_id' => true,
        'url' => true,
        'is_primary' => true,
        'created' => true,
        'modified' => true,
        'product' => true,
    ];
}
