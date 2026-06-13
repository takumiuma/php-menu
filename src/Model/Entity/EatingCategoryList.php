<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EatingCategoryList Entity
 *
 * @property int $category_id
 * @property string $category_name
 */
class EatingCategoryList extends Entity
{
    protected array $_accessible = [
        'category_name' => true,
    ];

    protected array $_hidden = ['_joinData'];
}
