<?php
/**
 * The following code, none of which has BUG.
 *
 * @author: BD<liuxingwu@duoguan.com>
 * @date: 2019/8/4 23:43
 */

use xin\articlecollect\ArticleCollect;

require_once '../vendor/autoload.php';

$data = ArticleCollect::url('https://mp.weixin.qq.com/s/3vD2wppFR7Ljl4nO9p97uA');
var_dump($data);
