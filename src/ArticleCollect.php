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
	 *
	 * @var array
	 */
	private static $urlRule = [
		'wechat' => '(http|https)\://mp.weixin.qq.com/',
	];

	/**
	 * 根据url进行解析
	 *
	 * @param string $url
	 */
	public static function url($url){
		preg_match("/(http|https):\/\/(.*?)/", $url, $matches);
		var_dump($matches);
//		$name = self::parseUrl($url);
//		var_dump($name);
	}

	public static function parseUrl($url){
		foreach(self::$urlRule as $name => $rule){
			if(preg_match($rule, $url) !== false){
				return $name;
			}
		}

		return null;
	}

}
