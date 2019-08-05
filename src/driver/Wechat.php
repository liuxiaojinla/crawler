<?php
/**
 * The following code, none of which has BUG.
 *
 * @author: BD<liuxingwu@duoguan.com>
 * @date: 2019/8/5 14:13
 */

namespace xin\articlecollect\driver;

use QL\Dom\Elements;
use QL\QueryList;
use xin\articlecollect\AbsArticleCollect;

/**
 * 微信公众号
 *
 * @package xin\articlecollect\driver
 */
class Wechat extends AbsArticleCollect{

	/**
	 * 内容解析
	 *
	 * @param string $content HTML内容
	 * @return array
	 */
	public function parse($content){
		$query = QueryList::html($content);
		$title = $query->find('.rich_media_title')->text();

		$content = $query->find('.rich_media_content');
		$content->find('img')->map(function(Elements $item){
			$item->removeAttr('data-before-oversubscription-url');
			$imgUrl = $item->attr('data-src');
			$item->removeAttr('data-src');
			if($imgUrl){
				$item->attr('src', $imgUrl);
			}

			return $item;
		});
		$content = $content->html();

		return [
			'title'   => $title,
			'content' => $content,
		];
	}
}
