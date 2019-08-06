<?php
/**
 * The following code, none of which has BUG.
 *
 * @author: BD<liuxingwu@duoguan.com>
 * @date: 2019/8/6 15:47
 */

namespace xin\articlecollect\driver;

use QL\QueryList;
use xin\articlecollect\AbsArticleCollect;

class Cnblogs extends AbsArticleCollect{

	/**
	 * 内容解析
	 *
	 * @param string $data HTML内容
	 * @return array
	 */
	public function parse($data){
		$query = QueryList::html($data);
		$title = $query->find('#cb_post_title_url')->text();

		$createTime = $query->find('#post-date')->text();
		$createTime = strtotime($createTime);

		$viewCount = $query->find('#post_view_count')->text();

		$content = $query->find('.blogpost-body');
		$content->find('p:eq(0)')->remove();
		$content = $content->html();

		return [
			'title'       => $title,
			'content'     => $content,
			'view_count'  => $viewCount,
			'create_time' => $createTime,
		];
	}
}
