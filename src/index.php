<?php
require_once('assets/lib/feed_note.php');

// ライブがある時はtrue
$live_flg = true;
?>
<!DOCTYPE html>
<html lang="ja" prefix="og: http://ogp.me/ns#">

<head>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/assets/inc/tag-tp.inc'); ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>【公式】ブックエンズ オフィシャルウェブサイト</title>
    <meta name="description" content="ブックエンズは関西を中心に活動している4人組バンドです。それぞれの個性にあふれた楽曲は、時にはキャッチー、時にはマニアックな魅力で貴方を楽しませてくれることでしょう。">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <script src="assets/js/utility/hook-all.js"></script>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/assets/img/common/apple-touch-icon.png">
    <link rel="shortcut icon" href="/assets/img/common/apple-touch-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="apple-touch-icon" href="/assets/img/common/apple-touch-icon.png">
    <link rel="apple-touch-startup-image" href="/assets/img/common/homescreen/launch-640x1136.png" media="(device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/assets/img/common/homescreen/launch-750x1334.png" media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/assets/img/common/homescreen/launch-1125x2436.png" media="(device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/assets/img/common/homescreen/launch-1242x2208.png" media="(device-width: 414px) and (device-height: 736px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="ブックエンズ">
    <meta property="og:url" content="https://bookends.me">
    <meta property="og:type" content="website">
    <meta property="og:title" content="ブックエンズ オフィシャルウェブサイト">
    <meta property="og:image" content="https://bookends.me/assets/img/common/ogp.jpg">
    <meta property="og:description" content="ブックエンズは関西を中心に活動している4人組バンドです。それぞれの個性にあふれた楽曲は、時にはキャッチー、時にはマニアックな魅力で貴方を楽しませてくれることでしょう。">
    <meta property="og:site_name" content="ブックエンズ オフィシャルウェブサイト">
    <meta property="og:locale" content="ja_JP">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@bookends_me">
    <!--[if lt IE 9]>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv-printshiv.min.js"></script>
	<![endif]-->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/index/style.css">
</head>

<body>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/assets/inc/tag-bt.inc'); ?>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/assets/inc/loader.inc'); ?>
    <div class="l-page-wrapper">
        <div id="page" class="l-page">
            <div class="l-page__header">
                <?php include($_SERVER['DOCUMENT_ROOT'] . '/assets/inc/header.inc'); ?>
                <!-- .l-page__header // -->
            </div>

            <div class="l-page__main">
                <section class="sec-intro">
                    <div class="sec-intro__mv">
                        <h1 class="hdg">大阪で活動する5人組ポップバンド</h1>
                        <p class="img"><img src="assets/img/index/mv_main.png" alt="ブックエンズ"></p>
                        <h2 class="catch"><img src="assets/img/index/mv_catch.svg" alt="ブックエンズ オフィシャルサイト"></h2>
                        <p class="more"><a href="#a-welcome" class="js-scroller">下へ</a></p>
                    </div>
                    <div class="sec-intro__welcome" id="a-welcome">
                        <p class="text">
                            ブックエンズのホームページをご覧いただき<br class="mi-sp">ありがとうございます。<br>
                            ブックエンズは2016年結成した関西・大阪を中心に<br class="mi-sp">活動している5人組ポップバンドです。<br>
                            ライブを中心に活動してますが、結成当初から<br class="mi-sp">楽曲制作・レコーディングを重ねており、<br>
                            これまで配信限定シングルを4曲、配信限定EPを1枚、<br class="mi-sp">1フルアルバムを枚（配信・CD）リリースしました。<br>
                            現在は2025年リリース予定の2ndアルバム制作を中心に<br class="mi-sp">1マイペースにライブ活動を行っております。<br>
                            ぜひともPOPが過ぎる楽曲をお聴きください！
                        </p>
                    </div>
                    <!-- .sec-intro // -->
                </section>

                <section class="sec-info section-deg" id="info">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><span><img src="/assets/img/common/hdg_info_k.svg" alt="新着情報"></span></h1>
                        <div class="l-section">
                            <dl class="sec-info__list">
                                <dt class="sec-info__list-date">2026/06/01</dt>
                                <dd class="sec-info__list-txt">ライブ情報更新しました！
 									<div class="sec-info__list-inner">
                                         <p>
                                            詳細はライブ情報をご覧ください！<br>
                                            →&nbsp;<a href="#live" class="js-scroller">ライブ情報を見る</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2023/12/09</dt>
                                <dd class="sec-info__list-txt">配信限定シングル「めざめ（Wake up! Christmas）」一斉配信決定！
                                    <div class="sec-info__list-inner">
                                        <p>
                                            12月23日より配信限定4thシングル「めざめ（Wake up! Christmas）」の配信が決定しました。<br>
                                            各配信サイトで試聴・購入が可能です。<br>
                                            素敵なジャケットは今回もイラストレーター <a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さんに手がけていただきました。<br>
                                            →&nbsp;<a href="#discography" class="js-scroller">詳細を見る</a>
                                        </p>
                                    </div>
                                    <p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                </dd>
                                <dt class="sec-info__list-date">2023/11/25</dt>
                                <dd class="sec-info__list-txt">新メンバー加入のお知らせ
 									<div class="sec-info__list-inner">
                                         <p>
                                            11/24のムジカジャポニカのライブよりTateFujiのメンバーでおなじみの立岩がギター・コーラスで加入しました。<br>
                                            これまで以上に深みと幅の広がったブックエンズをお楽しみに！
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2023/03/23</dt>
                                <dd class="sec-info__list-txt">配信限定EP「silver tabby EP」一斉配信開始！
                                    <div class="sec-info__list-inner">
                                        <p>
                                            3月23日より配信限定EP「silver tabby EP」の配信が開始しました。<br>
                                            各配信サイトで試聴・購入が可能です。<br>
                                            素敵なジャケットは今回もイラストレーター <a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さんに手がけていただきました。<br>
                                            →&nbsp;<a href="#discography" class="js-scroller">詳細を見る</a>
                                        </p>
                                    </div>
                                    <p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                </dd>
                                <?php /*
                                <dt class="sec-info__list-date">2023/01/15</dt>
                                <dd class="sec-info__list-txt">3/4（土） 初の東京ライブが決定！
 									<div class="sec-info__list-inner">
                                         <p>
                                            2023/3/4（土）<br>
                                            ライナス・オブ・ハリウッド来日公演（東京公演）のOpening Actをブックエンズが務めることになりました。<br>
                                            →&nbsp;<a href="#live" class="js-scroller">ライブ情報を見る</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2023/01/03</dt>
                                <dd class="sec-info__list-txt">3/5（日） 初の名古屋ライブが決定！
 									<div class="sec-info__list-inner">
                                         <p>
                                            2023/3/5（日）<br>
                                            はやあしさん企画「なごやかなおさかなと春のよろこび」<br>
                                            →&nbsp;<a href="#live" class="js-scroller">ライブ情報を見る</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2022/12/29</dt>
                                <dd class="sec-info__list-txt">12/29（木） 2022年最後のライブが決定！
 									<div class="sec-info__list-inner">
                                         <p>
                                            2022/12/29（木）<br>
                                            club WONDER企画「7-A忘年会2022」<br>
                                            →&nbsp;<a href="#live" class="js-scroller">ライブ情報を見る</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2022/10/01</dt>
                                <dd class="sec-info__list-txt">10/29（土） 久しぶりのライブが決定しました！
 									<div class="sec-info__list-inner">
                                         <p>
                                            2022/10/29（土）<br>
                                            club WONDER企画「7-A音楽会 Vol.40 『Bye Bye Summer』」<br>
                                            →&nbsp;<a href="#live" class="js-scroller">ライブ情報を見る</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2022/06/26</dt>
                                <dd class="sec-info__list-txt">7/2（土）FM COCOLOの人気番組「SATURDAY MAGNIFICENT CAMP」にゲスト出演決定！
 									<div class="sec-info__list-inner">
 										<p>
                                         FM COCOLOの人気番組「SATURDAY MAGNIFICENT CAMP」にブックエンズの寺田、中藤の両ソングライターがレコ発前日の7/2（土）にゲストで生出演することになりました。<br>
                                         DJ 加美 幸伸さんとのトーク、ぜひともご聴取ください！<br>
                                         2022/7/2（土）14時台の生出演となります。
                                            →&nbsp;<a href="https://cocolo.jp/service/homepage/index/6140" target="_blank">番組公式ブログ</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                */ ?>
                                 <?php /*
                                 <dt class="sec-info__list-date">2022/05/27</dt>
                                <dd class="sec-info__list-txt">「はじめてのブックエンズ」ディスクユニオンでの取り扱い決定！
 									<div class="sec-info__list-inner">
 										<p>
                                         「はじめてのブックエンズ」ディスクユニオン様にて6月22日よりお取り扱いいただけることになりました！
                                         早速ディスクユニオン オンラインショップにて予約開始しておりますのでぜひともご覧ください！
                                            →&nbsp;<a href="https://diskunion.net/jp/ct/detail/1008498903" target="_blank">ディスクユニオン オンラインショップ</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>

                                <dt class="sec-info__list-date">2022/05/25</dt>
                                <dd class="sec-info__list-txt">「はじめてのブックエンズ」レコ発第二弾、詳細決定しました！
 									<div class="sec-info__list-inner">
                                         <p>
                                         ポップヴァリュー・レヴューVol.1 『レコ発も二度目なら…』<br>
                                            →&nbsp;<a href="#live" class="js-scroller">ライブ情報を見る</a>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2022/03/23</dt>
                                <dd class="sec-info__list-txt">1stフルアルバム「はじめてのブックエンズ」CD発売開始！
 									<div class="sec-info__list-inner">
 										<p>
                                            2022年3月23日にCD発売の1stフルアルバム「はじめてのブックエンズ」<br>
                                            本日3月23日より自主レーベル「POPVALUE RECORDS」のサイトより発売開始しました。<br>
                                            →&nbsp;<a href="https://popvalue.jp" target="_blank">POPVALUE RECORDS</a><br>
                                            また、以下店舗でも取扱っておりますので、お立ち寄りの際はぜひとも店舗にてご購入ください。<br>
                                            パイドパイパーハウス（タワーレコード渋谷店内）<br>ジャンゴレコード（奈良市）<br>ノラバー（東京都西東京市）<br>チグニッタ（大阪市西区京町堀）<br>
                                            ※その他、取扱店舗は随時お知らせいたします。
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>

                                <dt class="sec-info__list-date">2022/03/14</dt>
                                <dd class="sec-info__list-txt">1stフルアルバム「はじめてのブックエンズ」予約発売開始！
 									<div class="sec-info__list-inner">
 										<p>
                                            2022年3月23日にCD発売の1stフルアルバム「はじめてのブックエンズ」<br>
                                            本日3月14日より自主レーベル「POPVALUE RECORDS」のサイトより予約発売開始しました。<br>
                                            →&nbsp;<a href="https://popvalue.jp" target="_blank">POPVALUE RECORDS</a><br>
 										</p>
 									</div>
 									<p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
 								</dd>
                                <dt class="sec-info__list-date">2020/07/27</dt>
                                <dd class="sec-info__list-txt">ノラオンナさんの新曲「フルーツサンドウィッチ」に参加しました。
                                    <div class="sec-info__list-inner">
                                        <p>
                                            7月27日に配信開始のノラオンナさんのニューシングル「フルーツサンドウィッチ」にブックエンズが共同アレンジ・演奏・コーラスで参加しました。<br>
                                            コロナ禍の中で、主にリモートでやりとりしレコーディングもそれぞれで行いましたが、最高に素敵な楽曲に仕上がりました。<br>
                                            こんな素敵な機会をいただいたノラオンナさんに感謝です♪<br>ぜひともお聴きください！<br>
                                            →&nbsp;<a href="https://youtu.be/J6lKuyGWMNo" target="_blank">ミュージックビデオを見る</a><br>
                                            →&nbsp;<a href="https://noraonna.amebaownd.com/posts/9044771" target="_blank">楽曲紹介ページを見る</a>
                                        </p>
                                    </div>
                                    <p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                </dd>
                                <dt class="sec-info__list-date">2020/06/01</dt>
                                <dd class="sec-info__list-txt">配信シングル第三弾「カーニバル2020」リリックビデオフルバージョン公開
                                    <div class="sec-info__list-inner">
                                        <p>
                                            5月16日に配信開始のシングル第三弾「カーニバル2020」のリリックビデオフルバージョンを公開しました。<br>
                                            →&nbsp;<a href="https://youtu.be/oIzIjLRmKjc" target="_blank">リリックビデオフルバージョンを見る</a>
                                        </p>
                                    </div>
                                    <p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                </dd>
                                <dt class="sec-info__list-date">2020/05/16</dt>
                                <dd class="sec-info__list-txt">配信シングル第三弾「カーニバル2020」一斉配信開始！
                                    <div class="sec-info__list-inner">
                                        <p>
                                            本日5月16日より配信シングル第三弾「カーニバル2020」の配信が開始しました。<br>
                                            各配信サイトで試聴・購入が可能です。<br>
                                            素敵なジャケットは今回もイラストレーター <a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さんに手がけていただきました。<br>
                                            また今回は初のリリックビデオを作成中！ショートバージョンを先行公開してますのでぜひともご覧ください。<br>
                                            →&nbsp;<a href="https://youtu.be/dOuhx_OiUyI" target="_blank">リリックビデオショートバージョンを見る</a><br>
                                            →&nbsp;<a href="https://music.apple.com/jp/album/%E3%82%AB%E3%83%BC%E3%83%8B%E3%83%90%E3%83%AB2020/1511797856?i=1511797859" target="_blank">iTunesを開く</a>
                                        </p>
                                    </div>
                                    <p class="sec-info__list-btn"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                </dd>
                                <?php */ ?>
                            </dl>
                        </div>
                    </div>
                    <!-- .sec-info // -->
                </section>

                <section class="sec-live section-deg" id="live">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><span><img src="/assets/img/common/hdg_live.svg" alt="ライブ情報"></span></h1>
                        <p class="m-section-lead">ブックエンズは大阪を中心に<br class="mi-sp">ライブ活動をしております。<br>チケットのご予約・購入は<br class="mi-sp"><a href="#contact" class="js-scroller">お問い合わせフォーム</a>より承っておりますので<br class="mi-sp">気軽にお問い合わせください。</p>
                        <div class="l-section">
                            <?php if ($live_flg) { ?>
                                <dl class="sec-live__list">
                                    <dt class="sec-live__list-date">2026/8/9（日）</dt>
                                    <dd class="sec-live__list-txt">
                                        <dl class="live-info">
                                            <dt class="live-info__hdg">【会場】</dt>
                                            <dd class="live-info__txt"><a href="https://iori-unshudo.com/" target="_blank">北浜・雲州堂</a></dd>
                                            <dt class="live-info__hdg">【時間】</dt>
                                            <dd class="live-info__txt">開場 18:00 / 開演 18:30 </dd>
                                            <dt class="live-info__hdg">【料金】</dt>
                                            <dd class="live-info__txt">前売：4000円 / 当日：4500円 +1ドリンクオーダー600円</dd>
                                            <dt class="live-info__hdg">【共演】</dt>
                                            <dd class="live-info__txt">綿内克幸（ゲスト 西村哲也、OSAKA TENDER WEEKEND BAND）/ トロイと僕らは</dd>
                                        </dl>
                                        <div class="sec-live__list-inner">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【詳細】</dt>
                                                <dd class="live-info__txt">
                                                    OSAKA TENDER WEEKENDERS 〜世界と週末に優しさを〜<br>
                                                    ご予約はこちらから→&nbsp;<a href="#contact" class="js-scroller">ご予約フォーム</a>
                                                </dd>
                                            </dl>
                                            <figure class="live-img">
                                                <img src="assets/img/index/live_img_20260809_01.jpg" alt="">
                                            </figure>
                                        </div>
                                        <p class="sec-live__list-btn sec-live__list-btn--close"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                    </dd>
                                </dl>
                                <?php
                                 /* ソースコード保存用
                                 <dl class="sec-live__list">
                                    <dt class="sec-live__list-date">2020/07/04（日）</dt>
                                    <dd class="sec-live__list-txt">
                                        <dl class="live-info">
                                            <dt class="live-info__hdg">【会場】</dt>
                                            <dd class="live-info__txt"><a href="http://www.elevate.jp/" target="_blank">大阪・塚本エレバティ</a></dd>
                                            <dt class="live-info__hdg">【時間】</dt>
                                            <dd class="live-info__txt">開場 未定 / 開演 15:00 </dd>
                                            <dt class="live-info__hdg">【料金】</dt>
                                            <dd class="live-info__txt">2,000円</dd>
                                            <dt class="live-info__hdg">【共演】</dt>
                                            <dd class="live-info__txt">painful（ペインフル） / 特攻一番機（DJ） / ケツ持ち麗泥子（DJ） / キングジョー（DJ）</dd>
                                        </dl>
                                        <div class="sec-live__list-inner">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【詳細】</dt>
                                                <dd class="live-info__txt">
                                                    ペインフル presents「magical pain friends」<br>
                                                    先日初の音源「magical mail friends」をリリースしたペインフルのレコ発第二弾イベントへお呼ばれました。<br>
                                                    昨年のイベント以来の塚本エレバティ、そしてライブあり、DJありの素敵なイベントで楽しいライブになりそうです。<br>
                                                    ※本イベントは4/29からの延期のイベントとなります。<br>
                                                    ご予約はこちらから→&nbsp;<a href="#contact" class="js-scroller">ご予約フォーム</a>
                                                </dd>
                                            </dl>
                                            <figure class="live-img">
                                                <img src="assets/img/index/live_img_20210429_01.jpg" alt="">
                                            </figure>
                                            <figure class="live-img">
                                                <img src="assets/img/index/live_img_20210429_02.jpg" alt="">
                                                <figcaption>painful（ペインフル）</figcaption>
                                            </figure>
                                        </div>
                                        <p class="sec-live__list-btn sec-live__list-btn--close"><a href="#"><span class="open">[+ 詳細を見る]</span><span class="close">[- 詳細を閉じる]</span></a></p>
                                    </dd>
                                </dl>
                                 */
                                ?>
                            <?php } else { ?>
                                <p class="sec-live__txt">現在ライブの予定はありません。</p>
                            <?php } ?>
                            <div class="sec-live__past">
                                <div class="sec-live__past-inner">
                                    <h2 class="sec-live__past-hdg">過去のライブ</h2>
                                    <dl class="sec-live__list sec-live__list--past">
                                    <dt class="sec-live__list-date">2025/6/7</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">LIVE&SAKE 陰陽（ネガポジ）</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">フラフープス / 木村キリコ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2026/4/28</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">辻井バンド / 長屋ウクレレ部（Opening）</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2025/9/21</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">冬支度</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2025/5/25</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">LIVE&SAKE 陰陽（ネガポジ）</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ワイコ+アズサ(g)+栗本英明(b)+cherry(dr) / ミントクラブ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2024/8/18</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">永江孝志 / いわさきるかバンド</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2024/8/4</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">冬支度 / 磯たか子サウンズ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2024/6/8</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">LIVE&SAKE 陰陽（ネガポジ）</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ジャッカルズ / 西洋彦</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2024/5/26</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">京都木屋町・DEWEY</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">よしこストンfam / べべ(一人芝居)</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/12/29</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">東心斎橋club WONDER</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">TateFuji / Painful / 宮田ロウ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/12/16</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・BAR One</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">Rosy Posy / 片岡さわこ＆the Good Buzz</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/12/2</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">大仙公園（野外ステージ）</dd>
                                                <dt class="live-info__hdg">【詳細】</dt>
                                                <dd class="live-info__txt">灯しびとの集いの野外ステージにて原田茶飯事くんのバックバンドとして出演</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/11/24</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">双六亭</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/10/29</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">madoromi、冬支度、DJ：Noda’s Rockin’ Blues</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/10/22</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">原田茶飯事</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/9/23</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">東心斎橋club WONDER</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">TateFuji、ストロールーフ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/8/4</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">南堀江・ソーコアファクトリー</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">角田波健太波バンド、ケバブジョンソン、ムーズムズ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/6/24</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">サードストーン福島店</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">guest DJ：さくらいはじめ / modern<br>resident  DJ：GROOVE UNCHANT / GMBGM</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/6/7</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">painful（ペインフル）</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/3/5</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">名古屋・鶴舞 ＫＤハポン</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす、アジマカズキとフクラ・フクラ・レボリューションズ</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2023/3/4</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">東京・クローフィッシュ赤坂</dd>
                                                <dt class="live-info__hdg">【詳細】</dt>
                                                <dd class="live-info__txt">ライナス・オブ・ハリウッド来日公演（東京公演）のOpening Actとバックバンドを担当しました。</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2022/12/29</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">club WONDER</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">TateFuji / ふみ子（Saint Romance）</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.ヴィンテージ・フォーン・ソング 2.モーニング 3.今夜はFeel it! 4.ルーム 5.涙でちょうだい 6.カーニバル2020 7.バイバイサマー 8.ファイア 9.低気圧ボーイ（アンコール）</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2022/10/29</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">club WONDER</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ストロールーフ / 田中成道（TANAKA OF THE HAMADA, YeYe BAND）</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.今夜はFeel it! 2.ファイア 3.ラブライフ 4.低気圧ボーイ 5.涙でちょうだい 6.ルーム 7.カーニバル2020 8.バイバイサマー（アンコール）</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2022/07/03</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">塚本・エレバティ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">painful / フラフープス（Band set!）/ おおいしけいすけ（DJ） / お米炊き廉太郎（DJ） / てらだたかひこ（本棚）（DJ）</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.今夜はFeel it! 2.カーブ 3.ラブライフ 4.ルーム 5.涙でちょうだい 6.バイバイサマー 7.低気圧ボーイ 8.カーニバル2020 9.ヴィンテージ・フォーン・ソング 10.ファイア（アンコール）</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2022/04/30</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす / murmurmoo（solo）</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.今夜はFeel it! 2.カーブ 3.ラブライフ 4.ヴィンテージ・フォーン・ソング 5.バイバイサマー 6.涙でちょうだい 7.テヲ 8.モーニング 9.ひとり 10.ルーム 11.カーニバル2020 12.ファイア</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2022/04/03</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">京都・拾得（じっとく）</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">CHAINS / 永江孝志</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.今夜はFeel it! 2.カーブ 3.ラブライフ 4.モーニング 5.Black Vintage Phone 6.涙でちょうだい 7.バイバイサマー 8.カーニバル2020 9.ファイア</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2021/07/04</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">大阪・塚本エレバティ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">Painful（ペインフル） / 特攻一番機（DJ） / ケツ持ち麗泥子（DJ） / キングジョー（DJ）</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.ファイア 2.今夜はFeel it! 3.バイバイサマー 4.ラブライフ 5.涙でちょうだい 6.ルーム 7.カーニバル2020 8.Black Vintage Phone</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2021/04/03</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">京都・拾得（じっとく）</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">CHAINS</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.星に願いを 2.ファイア 3.今夜はFeel it! 4.バイバイサマー 5.ラブライフ 6.モーニング 7.涙でちょうだい 8.ひとり 9.ルーム 10.カーニバル2020 11.Black Vintage Phone</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2020/02/02</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">塚本・エレバティ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ノラオンナ / 宮田ロウBand / グルーヴあんちゃん（DJ）</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.福は内 鬼は外（Cover） 2.ラブライフ 3.今夜はFeel it! 4.涙でちょうだい 5.カーニバル2020 6.バイバイサマー（with ノラオンナ） 7.星に願いを 8.ファイア</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2020/01/19</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ハードレイン</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">フラフープス / 蒙楽 / The Folking Poors(JAPAN) / 彼女の想い出</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.モーニング 2.今夜はフィールイット 3.ラブライフ 4.バイバイサマー 5.涙でちょうだい 6.カーニバル2020 7.ファイア</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2020/01/05</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす / 永江孝志 / ノスタル人 / いわさきるかバンド / 伊藤せい子(夕凪)</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.今夜はフィールイット 2.ファイア 3.バイバイサマー 4.モーニング 5.カーニバル2020 6.涙でちょうだい</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2019/05/19</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">嶌岡大祐 / ぱぱぼっくす</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.星に願いを 2.黒電話 3.涙でちょうだい 4.ルーム 5.バイバイサマー 6.カーニバル2020 7.今夜はフィールイット 8.ファイア</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2018/09/22</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす / OK MUSICS</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.ファイア 2.バイバイサマー 3.カーニバル2020 4.カーブ 5.ラブライフ 6.モーニング 7.ひとり 8.涙でちょうだい</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2018/06/26</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす / 三好真弘</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.星に願いを 2.ファイア 3.モーニング 4.ラブライフ 5.ゆりかご 6.ひとり 7.涙でちょうだい</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2018/05/16</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">堺東・Goith</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">SPECIAL WACKYS</dd>
                                                <dt class="live-info__hdg">【曲目】</dt>
                                                <dd class="live-info__txt">1.ゆりかごから墓場まで 2.テヲ 3.ルーム 4.黒電話 5.ラブライフ 6.ひとり 7.モーニング</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2017/07/22</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす / Shutter and Love / 永江孝志</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2017/01/07</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">梅田・ムジカジャポニカ</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">ぱぱぼっくす / ノスタル人 / Shutter and Love</dd>
                                            </dl>
                                        </dd>
                                        <dt class="sec-live__list-date">2016/11/06</dt>
                                        <dd class="sec-live__list-txt">
                                            <dl class="live-info">
                                                <dt class="live-info__hdg">【会場】</dt>
                                                <dd class="live-info__txt">北浜・雲州堂</dd>
                                                <dt class="live-info__hdg">【共演】</dt>
                                                <dd class="live-info__txt">吉田ピンチ / あうんさん・すぅじい / 浅野大志+石濱匡雄</dd>
                                            </dl>
                                        </dd>
                                    </dl>
                                </div>
                                <p class="sec-live__past-btn"><a href="#"><span class="open">過去のライブ情報を見る</span><span class="close">過去のライブ情報を閉じる</span></a></p>
                            </div>
                        </div>
                    </div>
                    <!-- .sec-live // -->
                </section>

                <section class="sec-profile section-deg" id="profile">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><img src="/assets/img/common/hdg_profile.svg" alt="プロフィール"></h1>
                        <div class="l-section">
                        <p class="m-section-lead">
                            <span>2016年結成。寺田と野々村はエヴリデイ・ピープル、中藤はTateFuji 、という別のバンドで長く活動していましたが、お互いのバンドがそれぞれの事情で活動休止に。両者は何度かライヴハウスでの共演で友好を深めており、当時からお互いの音楽性にも共感していたことから、休止状態の二組が自然に一緒活動するようになりました。</span>
                            <span>当初は、中藤・寺田・野々村の3人で活動。その後、ベース担当の平田が加入。オーソドックスな4人編成に。<br class="mi-sp">そして2023年の秋にTateFujiのメンバーでもある立岩が新加入。ギター2本の5人編成となりました。</span>
                            <span>バンドは基本、それぞれのソングライターが各々の楽曲のメインヴォーカルをとる、という形をとっており、<br class="mi-sp">違った作風・個性がよい具合にマッチし、それがバンドの色として確立されることを目指しています。</span>
                        </p>
                        </div>
                        <div class="l-section">
                            <figure class="sec-profile__img"><img src="assets/img/index/profile_img_20240402.jpg" alt=""></figure>
                            <p class="sec-profile__txt">
                                中藤　世以 / ヴォーカル、ギター<br>
                                Sei Nakafuji (guitars, vocals)<br>
                                -<br>
                                立岩　知也 /  ギター、コーラス<br>
                                Tomoya Tateiwa (guitars, backing vocals)<br>
                                -<br>
                                野々村　芳嗣 / キーボード、コーラス<br>
                                Yoshi Nonomura (keyboards, backing vocals)<br>
                                -<br>
                                平田　剣吾 / ベース、コーラス<br>
                                Kengo Hirata (bass guitar, backing vocals)<br>
                                -<br>
                                寺田　貴彦 / ヴォーカル、ドラム<br>
                                Takahiko Terada (drums, vocals)
                            </p>
                        </div>
                    </div>
                    <!-- .sec-profile // -->
                </section>

                <section class="sec-discography section-deg" id="discography">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><img src="/assets/img/common/hdg_discography.svg" alt="音源"></h1>
                        <p class="m-section-lead">2023年12月23日 配信限定シングル「めざめ（Wake up! Christmas）」各配信サービスにて配信決定！</p>
                        <div class="l-section">
                            <div class="sec-discography__contents">
                                <div class="sec-discography__jacket">
                                    <figure class="img"><img src="assets/img/index/discography_img_mezame.png" alt="めざめ（Wake up! Christmas）"></figure>
                                    <div class="player">
                                    <iframe allow="autoplay *; encrypted-media *; fullscreen *; clipboard-write" frameborder="0" height="450" style="width:100%;max-width:660px;overflow:hidden;background:transparent;" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" src="https://embed.music.apple.com/jp/album/mezame-wake-up-christmas-single/1719872412"></iframe>
                                    </div>
                                    <p class="txt"><a href="https://linkco.re/UBtAR4gY" target="_blank">→各配信サービス一覧はこちら</a></p>
                                </div>
                                <div class="sec-discography__body">
                                    <h2 class="sec-discography__hdg">4th single 「めざめ（Wake up! Christmas）」</h2>
                                    <dl class="sec-discography__info">
                                        <dt class="sec-discography__info-hdg">【発売日】</dt>
                                        <dd class="sec-discography__info-txt">2023年12月23日</dd>
                                        <dt class="sec-discography__info-hdg">【価格】</dt>
                                        <dd class="sec-discography__info-txt">ダウンロード：204円〜 ※サブスクでの配信あり</dd>
                                        <dt class="sec-discography__info-hdg">【配信】</dt>
                                        <dd class="sec-discography__info-txt">iTunes、Google Play、Spotify、LINE MUSIC、他主要な配信サイトで配信中</dd>
                                        <dt class="sec-discography__info-hdg">【収録】</dt>
                                        <dd class="sec-discography__info-txt">めざめ（Wake up! Christmas）</dd>
                                        <dt class="sec-discography__info-hdg">【作詞 / 作曲】</dt>
                                        <dd class="sec-discography__info-txt">寺田 貴彦 / 中藤 世以</dd>
                                        <dt class="sec-discography__info-hdg">【アートワーク】</dt>
                                        <dd class="sec-discography__info-txt"><a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【詳細】</dt>
                                        <dd class="sec-discography__info-txt">待望の配信シングル第二弾<br>
                                            ブックエンズのクリスマスソングを出そう！という企画は4年前くらいからあったのですがなかなかタイミングが悪くて実現しませんでした。<br>
                                            去年はフルアルバムも出せたし今年こそは！ということでかなり前に作ってたデモから引っ張り出してきたのがこの曲でそこに寺田さんの歌詞を乗せました。カーニバル以来、久しぶりの共作になります。<br>
                                            実は候補曲は他にも2曲あって迷っていたのですが最終的にこの曲を選んで正解だったなと思います。<br>
                                            デモの段階で構成や全体的なアレンジはほとんど出来上がっていたのですが途中からバブリーな頃のJ-POPみたいにしたくなってみんなでアイデア出し合って作り上げました。<br>
                                            けんごくんの弾くスラップベースはブックエンズでは初めての試みですが今回のこの曲では見事にハマったと思っています。このベースがないとこの雰囲気は出せなかったなと。<br>
                                            子供の頃の楽しかったクリスマス、世界の悲しい現実、色んな情景が浮かびます<br>
                                            -<br>
                                            ※各主要配信サービスではほぼ配信されてますので各サービスで「ブックエンズ」「silver tabby」で検索ください。
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="sec-discography__contents">
                                <div class="sec-discography__jacket">
                                    <figure class="img"><img src="assets/img/index/discography_img_silvertabby-ep.png" alt="silver tabby EP"></figure>
                                    <div class="player">
                                    <iframe allow="autoplay *; encrypted-media *; fullscreen *; clipboard-write" frameborder="0" height="450" style="width:100%;max-width:660px;overflow:hidden;background:transparent;" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" src="https://embed.music.apple.com/jp/album/silver-tabby-ep/1678224890"></iframe>
                                    </div>
                                    <p class="txt"><a href="https://linkco.re/PAzuNsBT" target="_blank">→各配信サービス一覧はこちら</a></p>
                                </div>
                                <div class="sec-discography__body">
                                    <h2 class="sec-discography__hdg">1st EP 「silver tabby EP」</h2>
                                    <dl class="sec-discography__info">
                                        <dt class="sec-discography__info-hdg">【発売日】</dt>
                                        <dd class="sec-discography__info-txt">2023年3月23日</dd>
                                        <dt class="sec-discography__info-hdg">【価格】</dt>
                                        <dd class="sec-discography__info-txt">ダウンロード：917円〜 ※サブスクでの配信あり</dd>
                                        <dt class="sec-discography__info-hdg">【配信】</dt>
                                        <dd class="sec-discography__info-txt">iTunes、Google Play、Spotify、LINE MUSIC、他主要な配信サイトで配信中</dd>
                                        <dt class="sec-discography__info-hdg">【収録】</dt>
                                        <dd class="sec-discography__info-txt">タイトルチューン「silver tabby」を含む全5曲</dd>
                                        <dt class="sec-discography__info-hdg">【作詞 / 作曲】</dt>
                                        <dd class="sec-discography__info-txt">寺田 貴彦 / 中藤 世以</dd>
                                        <dt class="sec-discography__info-hdg">【アートワーク】</dt>
                                        <dd class="sec-discography__info-txt"><a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【詳細】</dt>
                                        <dd class="sec-discography__info-txt">ファーストフルアルバム『はじめてのブックエンズ』をリリースして、ちょうど１年。今回もまたまたポップなブックエンズの5曲入りEPが春の訪れと共に届きました。<br>
                                        愛猫とのエピソード、そして永遠の別れ。感情を抑えつつも、それが余計にエモーショナルに響くタイトルチューンは今までには無かった新機軸と言えるでしょう。<br>
                                        今回もふたりのソングライターの際立つ個性と、こだわりの音像であなたのお耳を楽しませること間違い無し。<br>
                                            -<br>
                                            ※各主要配信サービスではほぼ配信されてますので各サービスで「ブックエンズ」「silver tabby」で検索ください。
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="sec-discography__contents">
                                <div class="sec-discography__jacket">
                                    <figure class="img"><img src="assets/img/index/discography_img_1st_album.png" alt="はじめてのブックエンズ"></figure>
                                    <div class="player">
                                        <iframe allow="autoplay *; encrypted-media *; fullscreen *; clipboard-write" frameborder="0" height="450" style="width:100%;max-width:660px;overflow:hidden;background:transparent;" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" src="https://embed.music.apple.com/jp/album/%E3%81%AF%E3%81%98%E3%82%81%E3%81%A6%E3%81%AE%E3%83%96%E3%83%83%E3%82%AF%E3%82%A8%E3%83%B3%E3%82%BA/1609898481"></iframe>
                                    </div>
                                    <p class="txt"><a href="https://linkco.re/fmvMAvpv" target="_blank">→各配信サービス一覧はこちら</a></p>
                                </div>
                                <div class="sec-discography__body">
                                    <h2 class="sec-discography__hdg">1st album 「はじめてのブックエンズ」</h2>
                                    <dl class="sec-discography__info">
                                        <dt class="sec-discography__info-hdg">【CD発売日】</dt>
                                        <dd class="sec-discography__info-txt">2022年3月23日</dd>
                                        <dt class="sec-discography__info-hdg">【配信開始日】</dt>
                                        <dd class="sec-discography__info-txt">2022年2月23日</dd>
                                        <dt class="sec-discography__info-hdg">【価格】</dt>
                                        <dd class="sec-discography__info-txt">CD：2500円（税込）<a href="https://popvalue.jp" target="_blank">→CDの購入はこちら</a><br>ダウンロード：1500円〜※サブスクでの配信あり</dd>
                                        <dt class="sec-discography__info-hdg">【配信サイト】</dt>
                                        <dd class="sec-discography__info-txt">iTunes、Google Play、Spotify、LINE MUSIC、他主要な配信サイトで配信開始</dd>
                                        <dt class="sec-discography__info-hdg">【収録】</dt>
                                        <dd class="sec-discography__info-txt">配信シングル「バイバイサマー」「涙でちょうだい」「カーニバル2020」を含む全12曲</dd>
                                        <dt class="sec-discography__info-hdg">【アートワーク】</dt>
                                        <dd class="sec-discography__info-txt"><a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【ライナーノーツ】</dt>
                                        <dd class="sec-discography__info-txt"><a href="http://popsagogo.blog29.fc2.com/" target="_blank">上柴とおる</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【取扱店舗】</dt>
                                        <dd class="sec-discography__info-txt">パイドパイパーハウス（タワーレコード渋谷店内）、ジャンゴレコード（奈良市）、ノラバー（東京都西東京市）、チグニッタ（大阪市西区京町堀）、club WONDER（大阪・東心斎橋）</dd>
                                        <dt class="sec-discography__info-hdg">【詳細】</dt>
                                        <dd class="sec-discography__info-txt">
                                            2016年結成のブックエンズが地元関西での6年にわたる、ライヴ活動、楽曲制作活動を経て、満を持してお届けする1st フルアルバム。中藤世以と寺田貴彦、ふたりのソングライターが各々の楽曲でメインヴォーカルをとり、それぞれの個性が絶妙に混ざり合うポップ絵巻が繰り広げられる46分間。<br>
                                            曲によっては、熱く燃え上がる中藤のギター。オールラウンドな鍵盤奏者として、寺田とは長年活動を共にしてきた野々村の多彩なプレイ。そして、それらを大らかに支えるファットな平田のベース。練り上げられたバンドアレンジは、歌を生かしながらも、所々にトリッキーな仕掛けも満載。聴く人を飽きさせません。<br>
                                            丁寧に構成を紡いだ曲順で並べられた12曲のプレイリストは、もしもこれがアナログLPだったら・・・という仕掛けを忍ばせています。試しに6曲目が終わったら一旦プレーヤーを止めてお茶でも淹れてみては。再スタート、7曲目からB面が始まりますヨ。お手間でなければ、ね。<br>
                                            -<br>
                                            ※各主要配信サービスではほぼ配信されてますので各サービスで「ブックエンズ」「はじめてのブックエンズ」で検索ください。
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="sec-discography__contents">
                                <div class="sec-discography__jacket">
                                    <figure class="img"><img src="assets/img/index/discography_img_carnival2020.png" alt="カーニバル2020"></figure>
                                    <div class="player">
                                        <iframe allow="autoplay *; encrypted-media *;" frameborder="0" height="150" style="width:100%;max-width:100%;overflow:hidden;background:transparent;" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" src="https://embed.music.apple.com/jp/album/%E3%82%AB%E3%83%BC%E3%83%8B%E3%83%90%E3%83%AB2020-single/1511797856?app=music"></iframe>
                                    </div>
                                    <p class="txt"><a href="https://linkco.re/3V7RMgud" target="_blank">→各配信サービス一覧はこちら</a></p>
                                </div>
                                <div class="sec-discography__body">
                                    <h2 class="sec-discography__hdg">3rd single 「カーニバル2020」</h2>
                                    <dl class="sec-discography__info">
                                        <dt class="sec-discography__info-hdg">【発売日】</dt>
                                        <dd class="sec-discography__info-txt">2020年5月16日</dd>
                                        <dt class="sec-discography__info-hdg">【価格】</dt>
                                        <dd class="sec-discography__info-txt">ダウンロード：200円〜 ※サブスクでの配信あり</dd>
                                        <dt class="sec-discography__info-hdg">【配信】</dt>
                                        <dd class="sec-discography__info-txt">iTunes、Google Play、Spotify、LINE MUSIC、他主要な配信サイトで配信中</dd>
                                        <dt class="sec-discography__info-hdg">【収録曲】</dt>
                                        <dd class="sec-discography__info-txt">カーニバル2020</dd>
                                        <dt class="sec-discography__info-hdg">【作詞 / 作曲】</dt>
                                        <dd class="sec-discography__info-txt">寺田 貴彦 / 中藤 世以</dd>
                                        <dt class="sec-discography__info-hdg">【アートワーク】</dt>
                                        <dd class="sec-discography__info-txt"><a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【詳細】</dt>
                                        <dd class="sec-discography__info-txt">待望の配信シングル第三弾<br>
                                            近頃では誰の為だかわからなくなってしまったあの祭りが、自国で行われることに決定した2013年に感じた、「おい、僕らはこんな複雑な思いを抱えたまま世界中の友人達を笑顔で迎えることができるのかい？」という正直な感情を歌詞にしたためました。<br>
                                            しかし！なんとその祭りが予定通りには行われないという緊急事態発生！・・・というのは勿論皆さんご存知の通り。<br>
                                            そんなアクシデントまでもが、この楽曲を取り巻くドキュメントとして、未来への記録となるのかもなぁ、なんていう地に足の付かないふわふわとした感情。<br>
                                            ああそうだ、2020年はこんなキモチだったよな、って10年後くらいに振り返ってもらえる楽曲になれば。<br>
                                            作詞　寺田貴彦　作曲　中藤世以<br>
                                            ブックエンズ初のソングライターふたりの合作。<br>
                                            -<br>
                                            ※各主要配信サービスではほぼ配信されてますので各サービスで「ブックエンズ」「カーニバル2020」で検索ください。
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="sec-discography__contents">
                                <div class="sec-discography__jacket">
                                    <figure class="img"><img src="assets/img/index/discography_img_pechka.png" alt="涙でちょうだい"></figure>
                                    <div class="player">
                                        <iframe allow="autoplay *; encrypted-media *;" frameborder="0" height="150" style="width:100%;max-width:100%;overflow:hidden;background:transparent;" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" src="https://embed.music.apple.com/jp/album/%E6%B6%99%E3%81%A7%E3%81%A1%E3%82%87%E3%81%86%E3%81%A0%E3%81%84-single/1490099931?app=music"></iframe>
                                    </div>
                                    <p class="txt"><a href="https://linkco.re/46BUMF4G" target="_blank">→各配信サービス一覧はこちら</a></p>
                                </div>
                                <div class="sec-discography__body">
                                    <h2 class="sec-discography__hdg">2nd single 「涙でちょうだい」</h2>
                                    <dl class="sec-discography__info">
                                        <dt class="sec-discography__info-hdg">【発売日】</dt>
                                        <dd class="sec-discography__info-txt">2019年12月9日</dd>
                                        <dt class="sec-discography__info-hdg">【価格】</dt>
                                        <dd class="sec-discography__info-txt">ダウンロード：200円〜 ※サブスクでの配信あり</dd>
                                        <dt class="sec-discography__info-hdg">【配信】</dt>
                                        <dd class="sec-discography__info-txt">iTunes、Google Play、Spotify、LINE MUSIC、他主要な配信サイトで配信中</dd>
                                        <dt class="sec-discography__info-hdg">【収録曲】</dt>
                                        <dd class="sec-discography__info-txt">涙でちょうだい</dd>
                                        <dt class="sec-discography__info-hdg">【作詞・作曲】</dt>
                                        <dd class="sec-discography__info-txt">寺田 貴彦</dd>
                                        <dt class="sec-discography__info-hdg">【アートワーク】</dt>
                                        <dd class="sec-discography__info-txt"><a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【詳細】</dt>
                                        <dd class="sec-discography__info-txt">待望の配信シングル第二弾<br>
                                            さえない男が、その頭の中で繰り広げる恋模様。妄想の中ですらうまくいかないボクの恋。<br>
                                            そんなお涙ちょうだいの哀しいひとり芝居を演じるボクにハンカチーフ、差し出しておくれよ。もちろんキミもお芝居でいいから、涙ぐんでくれたりしたら・・・ね！<br>
                                            ・・・てな、貴方にも覚えのある、ちょいと滑稽な風景を、決してストレートではないポップ風味をまぶして、3分ちょっとに詰め込んでみました。<br>
                                            ご賞味くださいませ。<br>
                                            -<br>
                                            ※各主要配信サービスではほぼ配信されてますので各サービスで「ブックエンズ」「涙でちょうだい」で検索ください。
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="sec-discography__contents">
                                <div class="sec-discography__jacket">
                                    <figure class="img"><img src="assets/img/index/discography_img_byebyesummer.png" alt="バイバイサマー"></figure>
                                    <div class="player">
                                        <iframe allow="autoplay *; encrypted-media *;" frameborder="0" height="150" style="width:100%;max-width:100%;overflow:hidden;background:transparent;" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" src="https://embed.music.apple.com/jp/album/%E3%83%90%E3%82%A4%E3%83%90%E3%82%A4%E3%82%B5%E3%83%9E%E3%83%BC-single/1481742285?app=music"></iframe>
                                    </div>
                                    <p class="txt"><a href="https://linkco.re/6s4a7fEF" target="_blank">→各配信サービス一覧はこちら</a></p>
                                </div>
                                <div class="sec-discography__body">
                                    <h2 class="sec-discography__hdg">1st single 「バイバイサマー」</h2>
                                    <dl class="sec-discography__info">
                                        <dt class="sec-discography__info-hdg">【発売日】</dt>
                                        <dd class="sec-discography__info-txt">2019年9月30日</dd>
                                        <dt class="sec-discography__info-hdg">【価格】</dt>
                                        <dd class="sec-discography__info-txt">ダウンロード：200円〜 ※サブスクでの配信あり</dd>
                                        <dt class="sec-discography__info-hdg">【配信】</dt>
                                        <dd class="sec-discography__info-txt">iTunes、Google Play、Spotify、LINE MUSIC、他主要な配信サイトで配信中</dd>
                                        <dt class="sec-discography__info-hdg">【収録曲】</dt>
                                        <dd class="sec-discography__info-txt">バイバイサマー</dd>
                                        <dt class="sec-discography__info-hdg">【作詞・作曲】</dt>
                                        <dd class="sec-discography__info-txt">中藤 世以</dd>
                                        <dt class="sec-discography__info-hdg">【アートワーク】</dt>
                                        <dd class="sec-discography__info-txt"><a href="https://twitter.com/teradamay" target="_blank">寺田マユミ</a>さん</dd>
                                        <dt class="sec-discography__info-hdg">【詳細】</dt>
                                        <dd class="sec-discography__info-txt">待望の配信シングル第一弾<br>
                                            2017年にできた夏の終わりの切なさを表現した一曲。<br>
                                            デモの段階ではAOR風なアレンジを目指しておりましたが最終的にはストレートなポップスになりました。<br>
                                            -<br>
                                            ※各主要配信サービスではほぼ配信されてますので各サービスで「ブックエンズ」「バイバイサマー」で検索ください。
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- .sec-discography // -->
                </section>

                <section class="sec-movie section-deg" id="movie">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><img src="/assets/img/common/hdg_movie.svg" alt="動画配信"></h1>
                        <p class="m-section-lead">Youtubeチャンネルにてプロモーション映像・ライブ映像・デモ音源などを随時配信します。<br>ぜひともチャンネル登録よろしくお願いします！</p>
                        <div class="l-section">
                            <div class="sec-movie__yt">
                                <iframe width="1000" height="562" src="https://www.youtube-nocookie.com/embed/z0CJwDvmCLc?playsinline=1&rel=0" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <p class="sec-movie__btn c-btn c-btn--black"><a href="https://www.youtube.com/@bookends_me" target="_blank">Youtubeチャンネルはこちら</a></p>
                        </div>
                    </div>
                    <!-- .sec-movie // -->
                </section>

                <section class="sec-goods section-deg" id="goods">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><img src="/assets/img/common/hdg_goods.svg" alt="グッズ販売"></h1>
                        <p class="m-section-lead">はじめてのブックエンズ発売開始しました。<br>自主レーベル「POPVALUE RECORDS」での発売となります。</p>
                        <div class="l-section">
                            <ul class="sec-goods__list">
                                <li class="sec-goods__item">
                                    <figure><img src="assets/img/index/goods_01.png" alt="">
                                        <!--<figcaption>1st single「バイバイサマー」<br>CD版</figcaption>-->
                                    </figure>
                                </li>
                                <li class="sec-goods__item">
                                    <figure><img src="assets/img/index/goods_02.png" alt="">
                                        <!--<figcaption>Tシャツ（S/M/L）<br>バイバイサマー</figcaption>-->
                                    </figure>
                                </li>
                                <li class="sec-goods__item">
                                    <figure><img src="assets/img/index/goods_03.png" alt="">
                                        <!--<figcaption>Tシャツ（S/M/L）<br>ブックエンズ</figcaption>-->
                                    </figure>
                                </li>
                                <li class="sec-goods__item">
                                    <figure><img src="assets/img/index/goods_04.png" alt="">
                                        <!--<figcaption>2st single「涙でちょうだい」<br>CD版</figcaption>-->
                                    </figure>
                                </li>
                                <li class="sec-goods__item">
                                    <figure><img src="assets/img/index/goods_05.png" alt="">
                                        <!--<figcaption>2st single「涙でちょうだい」<br>CD版</figcaption>-->
                                    </figure>
                                </li>
                                <li class="sec-goods__item">
                                    <figure><img src="assets/img/index/goods_06.png" alt="">
                                        <!--<figcaption>2st single「涙でちょうだい」<br>CD版</figcaption>-->
                                    </figure>
                                </li>
                            </ul>
                            <p class="sec-goods__btn c-btn c-btn--blue"><a href="https://popvalue.jp" target="_blank">購入はこちら</a></p>
                        </div>
                    </div>
                    <!-- .sec-goods // -->
                </section>

                <section class="sec-blog section-deg" id="blog">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><img src="/assets/img/common/hdg_blog_k.svg" alt="ブログ"></h1>
                        <p class="m-section-lead">メンバーによるブログです。<br>音楽に関する様々な情報をゆるーく発信いたします。</p>
                        <div class="l-section">
                            <dl class="sec-blog__list">
                                <?php foreach ($note_feed as $item) {
                                    echo '<dt class="sec-blog__list-date">' . $item['date'] . '</dt>';
                                    echo '<dd class="sec-blog__list-txt"><a href="' . $item['link'] . '" target="_blank">' . $item['title'] . '</a></dd>';
                                }
                                ?>
                            </dl>
                            <p class="sec-blog__btn c-btn c-btn--white"><a href="https://note.mu/bookends" target="_blank">ブログはこちら</a></p>
                        </div>
                    </div>
                    <!-- .sec-blog // -->
                </section>

                <section class="sec-contact section-deg" id="contact">
                    <div class="l-wrap">
                        <h1 class="m-section-heading"><img src="/assets/img/common/hdg_contact.svg" alt="お問い合わせ"></h1>
                        <p class="m-section-lead">チケットのご予約やライブのお誘い等気軽にフォームよりお問い合わせください。<br>もしくはe-mail <a href="mailto:info@bookends.me">info@bookends.me</a> へお送りください。</p>
                        <div class="l-section">
                            <form id="form" method="post" role="form">
                                <dl class="sec-contact__form">
                                    <dt class="sec-contact__form-hdg">ご連絡について<span>※必須</span></dt>
                                    <dd class="sec-contact__form-input">
                                        <ul class="form-list" id="item">
                                            <li class="form-list__item"><input type="radio" name="item" value="チケットのご予約" id="item01" class="ipt-radio"><label class="radio" for="item01">チケットのご予約</label></li>
                                            <li class="form-list__item"><input type="radio" name="item" value="ライブ・イベント等への出演依頼" id="item02" class="ipt-radio"><label class="radio" for="item02">ライブ・イベント等への出演依頼</label></li>
                                            <li class="form-list__item"><input type="radio" name="item" value="その他" id="item03" class="ipt-radio"><label class="radio" for="item03">その他</label></li>
                                        </ul>
                                    </dd>
                                    <dt class="sec-contact__form-hdg">お名前<span>※必須</span></dt>
                                    <dd class="sec-contact__form-input"><input type="text" name="kname" value="" id="kname" class="c-input" maxlength="128"></dd>
                                    <dt class="sec-contact__form-hdg">ふりがな</dt>
                                    <dd class="sec-contact__form-input"><input type="text" name="fname" value="" id="fname" class="c-input" maxlength="128"></dd>
                                    <dt class="sec-contact__form-hdg">メールアドレス<span>※必須</span></dt>
                                    <dd class="sec-contact__form-input"><input type="text" name="email" value="" id="email" class="c-input" maxlength="128"></dd>
                                    <dt class="sec-contact__form-hdg">電話番号</dt>
                                    <dd class="sec-contact__form-input"><input type="text" name="tel" value="" id="tel" class="c-input" maxlength="20"></dd>
                                    <dt class="sec-contact__form-hdg">お問合せ内容<span>※必須</span></dt>
                                    <dd class="sec-contact__form-input"><textarea name="message" class="c-textarea" id="message" cols="50" rows="5" maxlength="1000"></textarea></dd>
                                </dl>
                                <p class="sec-contact__btn"><input type="submit" name="b_send" value="送信する" class="c-form-btn"></p>
                                <input type="hidden" name="token" id="token" value="">
                            </form>
                            <div class="comp-area">
                                <div id="contact-response" class="ajax-response"></div>
                                <div class="form-btn">
                                    <p class="form-btn__btn form-btn__btn--input"><input type="submit" name="" value="入力画面へ" class="c-form-btn"></p>
                                </div>
                            </div>
                            <div class="sec-contact__loader">
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                                <div>
                                    <div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- .sec-contact // -->
                </section>

                <!-- .l-page__main // -->
            </div>

            <div class="l-page__footer">
                <?php include($_SERVER['DOCUMENT_ROOT'] . '/assets/inc/footer.inc'); ?>
                <!-- .l-page__footer // -->
            </div>
            <!-- .l-page // -->
        </div>
        <!-- .l-page-wrapper // -->
    </div>

    <?php include($_SERVER['DOCUMENT_ROOT'] . '/assets/inc/js.inc'); ?>
</body>

</html>
