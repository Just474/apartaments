<?php

namespace Src\Controllers\Services;

use Src\Controllers\Controller;

class ComplexesServices
{
    public function getComplexes( int $id = 0 )
    {
        return $id == 0 ? \ORM::forTable('complexes')->findArray() : \ORM::forTable('complexes')->findOne($id);
    }

    function slugify($text)
    {
        // Массив транслита
        $translit = [
            'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i',
            'й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t',
            'у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'sch','ы'=>'y','э'=>'e','ю'=>'yu',
            'я'=>'ya','ь'=>'','ъ'=>'',

            // Заглавные буквы
            'А'=>'a','Б'=>'b','В'=>'v','Г'=>'g','Д'=>'d','Е'=>'e','Ё'=>'e','Ж'=>'zh','З'=>'z','И'=>'i',
            'Й'=>'y','К'=>'k','Л'=>'l','М'=>'m','Н'=>'n','О'=>'o','П'=>'p','Р'=>'r','С'=>'s','Т'=>'t',
            'У'=>'u','Ф'=>'f','Х'=>'h','Ц'=>'c','Ч'=>'ch','Ш'=>'sh','Щ'=>'sch','Ы'=>'y','Э'=>'e','Ю'=>'yu',
            'Я'=>'ya','Ь'=>'','Ъ'=>'',
        ];

        $text = strtr($text, $translit);

        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);

        $text = trim($text, '-');

        return strtolower($text);
    }

}