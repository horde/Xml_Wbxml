<?php

/**
 * Copyright 2003-2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @author  Anthony Mills <amills@pyramid6.com>
 * @package Xml_Wbxml
 */
class Horde_Xml_Wbxml_HashTable
{
    protected $_h;

    public function set($k, $v)
    {
        $this->_h[$k] = $v;
    }

    public function get($k)
    {
        return $this->_h[$k] ?? null;
    }
}
