<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EatingGenreList Entity
 *
 * @property int $genre_id
 * @property string $genre_name
 */
class EatingGenreList extends Entity
{
    protected array $_accessible = [
        'genre_name' => true,
    ];

    protected array $_hidden = ['_joinData'];
}
