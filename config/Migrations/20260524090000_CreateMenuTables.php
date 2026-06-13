<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMenuTables extends BaseMigration
{
    public function change(): void
    {
        // eating_genre_list
        $genreTable = $this->table('eating_genre_list', ['id' => false, 'primary_key' => ['genre_id']]);
        $genreTable->addColumn('genre_id', 'integer', [
            'autoIncrement' => true,
            'null' => false,
        ]);
        $genreTable->addColumn('genre_name', 'string', [
            'limit' => 50,
            'null' => false,
        ]);
        $genreTable->create();

        // eating_category_list
        $categoryTable = $this->table('eating_category_list', ['id' => false, 'primary_key' => ['category_id']]);
        $categoryTable->addColumn('category_id', 'integer', [
            'autoIncrement' => true,
            'null' => false,
        ]);
        $categoryTable->addColumn('category_name', 'string', [
            'limit' => 50,
            'null' => false,
        ]);
        $categoryTable->create();

        // menu_list
        $menuTable = $this->table('menu_list', ['id' => false, 'primary_key' => ['menu_id']]);
        $menuTable->addColumn('menu_id', 'integer', [
            'autoIncrement' => true,
            'null' => false,
        ]);
        $menuTable->addColumn('menu_name', 'string', [
            'limit' => 50,
            'null' => false,
        ]);
        $menuTable->create();

        // menu_genre_relation（中間テーブル）
        $menuGenreTable = $this->table('menu_genre_relation', ['id' => false, 'primary_key' => ['menu_id', 'genre_id']]);
        $menuGenreTable->addColumn('menu_id', 'integer', ['null' => false]);
        $menuGenreTable->addColumn('genre_id', 'integer', ['null' => false]);
        $menuGenreTable->addForeignKey('menu_id', 'menu_list', 'menu_id', ['delete' => 'CASCADE']);
        $menuGenreTable->addForeignKey('genre_id', 'eating_genre_list', 'genre_id', ['delete' => 'CASCADE']);
        $menuGenreTable->create();

        // menu_category_relation（中間テーブル）
        $menuCategoryTable = $this->table('menu_category_relation', ['id' => false, 'primary_key' => ['menu_id', 'category_id']]);
        $menuCategoryTable->addColumn('menu_id', 'integer', ['null' => false]);
        $menuCategoryTable->addColumn('category_id', 'integer', ['null' => false]);
        $menuCategoryTable->addForeignKey('menu_id', 'menu_list', 'menu_id', ['delete' => 'CASCADE']);
        $menuCategoryTable->addForeignKey('category_id', 'eating_category_list', 'category_id', ['delete' => 'CASCADE']);
        $menuCategoryTable->create();
    }
}
