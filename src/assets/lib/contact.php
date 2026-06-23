<?php
/**
* Ajax送信プログラム
*/
session_start();

if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'){

} else {
  echo 'アクセスエラー';
  exit();
}

//error_reporting((E_ALL|E_STRICT)^E_DEPRECATED);
//$return_array['flg'] = dirname(__FILE__)."/qdmail.php";

/*---------------------------------
 *  各種情報セット
 *--------------------------------*/
 // 文字コード設定
/** 出力文字コード  */
define("STCODE_OUTPUT","UTF-8");
/** PHP文字コード  */
define("STCODE_PHP","UTF-8");
/** メール送信文字コード  */
define("STCODE_MAIL","JIS");

 // メール基本設定
 /** メールタイトル  */
define("MAIL_TITLE","ホームページよりお問い合わせがございました");
define("MAIL_TITLE_RE","お問い合わせいただきありがとうございます");
/** 送信元アドレス  */
define("MAIL_FROM","contact@bookends.me");
/** 送信先アドレス  */
define('MAIL_TO','info@bookends.me');
//define('MAIL_TO','hirata@eyesofc.co.jp');
/** 送信者名  */
define("ADMIN_NAME","ブックエンズお問合せ窓口");

$token = !empty($_POST['token']) ? $_POST['token'] : '';
$item = !empty($_POST['item']) ? $_POST['item'] : '';
$kname = !empty($_POST['kname']) ? $_POST['kname'] : '';
$fname = !empty($_POST['fname']) ? $_POST['fname'] : '';
$email = !empty($_POST['email']) ? $_POST['email'] : '';
$tel = !empty($_POST['tel']) ? $_POST['tel'] : '';
$message = !empty($_POST['message']) ? $_POST['message'] : '';

if(
  $token != $_SESSION['token'] ||
	$item == '' ||
	$kname == '' ||
  $email == '' ||
	$message == ''
) {
	$mail_complete = false;
} else {
	$mail_complete = true;
}

// 簡易バリデートを通ったら送信処理
if($mail_complete)  {

/*----------------------------------------------
 *  管理メール送信処理
 *---------------------------------------------*/

// メール本文設定
$mail_text =  <<<EOF
ブックエンズのホームページよりお問い合わせがございました。

--お問合わせ内容--

【お問い合わせについて】
{$item}

【お名前】
{$kname}

【ふりがな】
{$fname}

【メールアドレス】
{$email}

【電話番号】
{$tel}

【お問い合わせ内容】
{$message}

EOF;

// 通常のphpメールで送信
$from = mb_encode_mimeheader(ADMIN_NAME)."<".MAIL_FROM.">";
$body = mb_convert_encoding($mail_text,STCODE_MAIL,"auto");
$title = "=?iso-2022-jp?B?".base64_encode(mb_convert_encoding(MAIL_TITLE, STCODE_MAIL, STCODE_PHP))."?=";
$header = "From: $from\nReply-To: ".$from."\nContent-Type: text/plain;charset=iso-2022-jp\nX-Mailer: PHP/".phpversion();

$mail_complete = mail(MAIL_TO, $title, $body, $header, "-f".MAIL_FROM);


// メール本文設定
$mail_text_re =  <<<EOF
この度はブックエンズへお問い合わせいただきありがとうございます。

内容を確認し、スタッフより折り返しご連絡させていただきますのお待ち下さい。

--お問合わせ内容--

【お問い合わせについて】
{$item}

【お名前】
{$kname}

【ふりがな】
{$fname}

【メールアドレス】
{$email}

【電話番号】
{$tel}

【お問い合わせ内容】
{$message}

♪∽♪∝♪——————————————————————————————————————————-♪∽♪∝♪
ブックエンズ
Email: info＠bookends.me
URL: https://bookends.me
Facebook: https://www.facebook.com/bookends.official/
Twitter: https://twitter.com/bookends_me
Instagram: https://www.instagram.com/bookends.me/
Youtube: http://localhost:3000/#
note(blog): https://note.mu/bookends
♪∽♪∝♪——————————————————————————————————————————-♪∽♪∝♪

EOF;

// 通常のphpメールで送信
$from_re  = mb_encode_mimeheader(ADMIN_NAME)."<".MAIL_FROM.">";
$body_re  = mb_convert_encoding($mail_text_re ,STCODE_MAIL,"auto");
$title_re  = "=?iso-2022-jp?B?".base64_encode(mb_convert_encoding(MAIL_TITLE_RE, STCODE_MAIL, STCODE_PHP))."?=";
$header_re  = "From: $from_re \nReply-To: ".$from_re ."\nContent-Type: text/plain;charset=iso-2022-jp\nX-Mailer: PHP/".phpversion();

$mail_complete_re = mail($email, $title_re , $body_re , $header_re , "-f".MAIL_FROM);
}

//$mail_complete = true;

if($mail_complete && $mail_complete_re) {
	// 送信成功
	$return_array	= array(
		'sendstatus'	=> 1
	);
} else {
	// エラー処理
	$return_array	= array(
		'sendstatus'	=> 2
	);
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode( $return_array );
