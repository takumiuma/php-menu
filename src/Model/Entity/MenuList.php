<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MenuList Entity
 *
 * @property int $menu_id
 * @property string $menu_name
 * @property \App\Model\Entity\EatingGenreList[] $eating_genre_lists
 * @property \App\Model\Entity\EatingCategoryList[] $eating_category_lists
 */
class MenuList extends Entity
{
    protected array $_accessible = [
        'menu_name' => true,
        'eating_genre_lists' => true,
        'eating_category_lists' => true,
    ];
}
