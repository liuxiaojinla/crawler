<?php
/**
 * Talents come from diligence, and knowledge is gained by accumulation.
 *
 * @author: 晋<657306123@qq.com>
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
	 * @param string $data HTML内容
	 * @return array
	 */
	public function parse($data);

}
