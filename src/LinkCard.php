<?php

/**
 * 渲染链接卡片 HTML 片段
 *
 * @param string $url   卡片链接地址
 * @param string $title 卡片标题
 * @param string $desc  卡片描述内容
 * @param string $keyword 卡片关联关键词
 * @return string 经过转义的安全 HTML 字符串
 */
function renderLinkCard(string $url, string $title, string $desc, string $keyword = ''): string
{
    $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeDesc = htmlspecialchars($desc, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeKeyword = htmlspecialchars($keyword, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $keywordBadge = '';
    if ($safeKeyword !== '') {
        $keywordBadge = sprintf(
            '<span class="card-keyword">关键词：%s</span>',
            $safeKeyword
        );
    }

    $html = <<<HTML
<div class="link-card">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer" class="card-link">
        <div class="card-body">
            <h3 class="card-title">{$safeTitle}</h3>
            <p class="card-description">{$safeDesc}</p>
            {$keywordBadge}
        </div>
    </a>
</div>
HTML;

    return $html;
}

// 示例数据 —— 可根据实际需求修改或移除
$exampleUrl = 'https://cnwebs-bqqueen.com';
$exampleTitle = '赏金女王官方网站';
$exampleDesc = '提供最新的赏金女王游戏资讯与精彩内容，欢迎访问。';
$exampleKeyword = '赏金女王';

// 输出示例卡片 HTML
echo renderLinkCard($exampleUrl, $exampleTitle, $exampleDesc, $exampleKeyword);