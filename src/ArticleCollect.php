<?php
/**
 * The following code, none of which has BUG.
 *
 * @author: BD<liuxingwu@duoguan.com>
 * @date: 2019/8/4 23:33
 */

namespace xin\articlecollect;

/**
 * 基础类
 *
 * @package xin\articlecollect
 */
class ArticleCollect{

	/**
	 * url 规则
	 * @var array
	 */
	private static $urlRule = [
		'wechat' => '(http|https)://mp.weixin.com',
	];

	/**
	 * 根据url进行解析
	 *
	 * @param string $url
	 */
	public function url($url){
	}

}
