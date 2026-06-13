<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MenuList Model
 *
 * @property \App\Model\Table\EatingGenreListTable $EatingGenreLists
 * @property \App\Model\Table\EatingCategoryListTable $EatingCategoryLists
 *
 * @method \App\Model\Entity\MenuList newEmptyEntity()
 * @method \App\Model\Entity\MenuList newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\MenuList patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\MenuList|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\MenuList saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 */
class MenuListTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('menu_list');
        $this->setDisplayField('menu_name');
        $this->setPrimaryKey('menu_id');

        $this->belongsToMany('EatingGenreLists', [
            'className' => 'EatingGenreList',
            'joinTable' => 'menu_genre_relation',
            'foreignKey' => 'menu_id',
            'targetForeignKey' => 'genre_id',
            'saveStrategy' => 'replace',
        ]);

        $this->belongsToMany('EatingCategoryLists', [
            'className' => 'EatingCategoryList',
            'joinTable' => 'menu_category_relation',
            'foreignKey' => 'menu_id',
            'targetForeignKey' => 'category_id',
            'saveStrategy' => 'replace',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('menu_name')
            ->maxLength('menu_name', 50)
            ->requirePresence('menu_name', 'create')
            ->notEmptyString('menu_name');

        return $validator;
    }
}
