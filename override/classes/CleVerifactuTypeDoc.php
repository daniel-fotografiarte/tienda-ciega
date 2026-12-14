<?php
/**
 *
 * (c) Clearis <sistemas@clearis.es>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 * @author Clearis
 * @copyright Clearis
 * @license Academic Free License (AFL 3.0)
 */
if (!defined('_PS_VERSION_')) { exit; }

class CleVerifactuTypeDoc extends ObjectModel
{
    /** @var int */
    public $id; // id_cleverifactutypedoc

    /** @var string Código “02”, “03”, ... */
    public $code;

    /** @var string Nombre traducible */
    public $name;

    public static $definition = [
        'table'     => 'verifactu_type_doc',
        'primary'   => 'id_cleverifactutypedoc',
        'multilang' => true, // <- usa _lang automáticamente
        'fields'    => [
            'code' => [
                'type'     => self::TYPE_STRING,
                'required' => true,
                'size'     => 5,
                'validate' => 'isCleanHtml',
            ],
            'name' => [
                'type'     => self::TYPE_STRING,
                'lang'     => true,   // <- campo traducible en _lang
                'required' => true,   // requerido al menos en el idioma por defecto
                'size'     => 255,
                'validate' => 'isCleanHtml',
            ],
        ],
    ];

    /**
     * Devuelve todas las filas de la tabla base, sin traducciones.
     */
    public static function getAllRows(): array
    {
        $sql = 'SELECT d.id_cleverifactutypedoc, d.code
                FROM `'._DB_PREFIX_.'verifactu_type_doc` d
                ORDER BY d.code ASC';
        return Db::getInstance()->executeS($sql) ?: [];
    }

    /**
     * Devuelve todas las filas con nombre en el idioma dado.
     * Si no hay traducción, hace fallback al propio code.
     */
    public static function getAllRowsByLang(int $id_lang): array
    {
        $sql = 'SELECT d.id_cleverifactutypedoc, d.code, dl.name
                FROM `'._DB_PREFIX_.'verifactu_type_doc` d
                LEFT JOIN `'._DB_PREFIX_.'verifactu_type_doc_lang` dl
                  ON dl.id_cleverifactutypedoc = d.id_cleverifactutypedoc
                 AND dl.id_lang = '.(int)$id_lang.'
                ORDER BY d.code ASC';

        $rows = Db::getInstance()->executeS($sql) ?: [];
        foreach ($rows as &$r) {
            if (!isset($r['name']) || $r['name'] === '') {
                $r['name'] = $r['code']; // fallback sencillo
            }
        }
        unset($r);

        return $rows;
    }

    /**
     * Devuelve el ID por code, o null si no existe.
     */
    public static function getIdByCode(string $code): ?int
    {
        $id = Db::getInstance()->getValue(
            'SELECT id_cleverifactutypedoc
             FROM `'._DB_PREFIX_.'verifactu_type_doc`
             WHERE code = "'.pSQL($code).'"'
        );
        return $id ? (int)$id : null;
    }

    /**
     * Devuelve una fila por code (con nombre en el idioma dado).
     */
    public static function getRowByCode(string $code, ?int $id_lang = null): ?array
    {
        if ($id_lang) {
            $sql = 'SELECT d.id_cleverifactutypedoc, d.code, dl.name
                    FROM `'._DB_PREFIX_.'verifactu_type_doc` d
                    LEFT JOIN `'._DB_PREFIX_.'verifactu_type_doc_lang` dl
                      ON dl.id_cleverifactutypedoc = d.id_cleverifactutypedoc
                     AND dl.id_lang = '.(int)$id_lang.'
                    WHERE d.code = "'.pSQL($code).'"
                    LIMIT 1';
        } else {
            $sql = 'SELECT d.id_cleverifactutypedoc, d.code
                    FROM `'._DB_PREFIX_.'verifactu_type_doc` d
                    WHERE d.code = "'.pSQL($code).'"
                    LIMIT 1';
        }

        $row = Db::getInstance()->getRow($sql);
        if (!$row) {
            return null;
        }
        if ($id_lang && (!isset($row['name']) || $row['name'] === '')) {
            $row['name'] = $row['code'];
        }
        return $row;
    }
}
