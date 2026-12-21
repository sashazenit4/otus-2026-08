<?php

namespace Otus\Rest;

use Otus\Orm\AuthorTable;
use Otus\Orm\BookTable;

class OtusBook
{
    public static function add(array $arParams, int $navStart, \CRestServer $server): array|int
    {
        $authors = $arParams['BOOK']['AUTHORS'];
        unset($arParams['BOOK']['AUTHORS']);
        $bookAddResult = BookTable::add($arParams['BOOK']);
        $newBookId = $bookAddResult->getId();
        $bookObject = BookTable::getById($newBookId)->fetchObject() ?? (object)[];

        $authors = explode(', ', $authors);
        foreach ($authors as $authorFullName) {
            $authorName = explode(' ', $authorFullName)[0];
            $authorLastName = explode(' ', $authorFullName)[1];
            $authorAddResult = AuthorTable::add([
                'FIRST_NAME' => $authorName,
                'LAST_NAME' => $authorLastName,
            ]);
            $authorObject = AuthorTable::getById($authorAddResult->getId())->fetchObject() ?? (object)[];
            $bookObject->addToAuthors($authorObject);
        }

        $bookObject->save();
        return $newBookId;
    }
}
