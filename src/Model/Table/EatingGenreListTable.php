<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EatingGenreList Model
 *
 * @method \App\Model\Entity\EatingGenreList newEmptyEntity()
 * @method \App\Model\Entity\EatingGenreList|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 */
class EatingGenreListTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('eating_genre_list');
        $this->setDisplayField('genre_name');
        $this->setPrimaryKey('genre_id');

        $this->belongsToMany('MenuLists', [
            'joinTable' => 'menu_genre_relation',
            'foreignKey' => 'genre_id',
            'targetForeignKey' => 'menu_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('genre_name')
            ->maxLength('genre_name', 50)
            ->requirePresence('genre_name', 'create')
            ->notEmptyString('genre_name');

        return $validator;
    }
}
