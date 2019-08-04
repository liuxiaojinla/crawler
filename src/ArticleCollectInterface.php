<?php
/**
 * The following code, none of which has BUG.
 *
 * @author: BD<liuxingwu@duoguan.com>
 * @date: 2019/8/4 23:31
 */

namespace xin\articlecollect;

/**
 * 文章搜集器接口
 *
 * @package xin\articlecollect
 */
interface ArticleCollectInterface{

	/**
	 * 内容解析
	 *
	 * @param string $content HTML内容
	 * @return array
	 */
	public function parse($content);

}
