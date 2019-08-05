<?php
/**
 * The following code, none of which has BUG.
 *
 * @author: BD<liuxingwu@duoguan.com>
 * @date: 2019/8/4 23:43
 */

use xin\articlecollect\ArticleCollect;

require_once '../vendor/autoload.php';

//$data = ArticleCollect::url('https://mp.weixin.qq.com/s/3vD2wppFR7Ljl4nO9p97uA');
//$data = ArticleCollect::url('https://blog.csdn.net/jimlong/article/details/8606005');
//$data = ArticleCollect::url('https://www.jianshu.com/p/871c604d9aa2');
$data = ArticleCollect::url('http://www.ruanyifeng.com/blog/2019/08/information-theory.html');
var_dump($data);
