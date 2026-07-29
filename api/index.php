<?php
error_reporting( 0 );
$curl = curl_init( "https://www.altercpa.one/fltr/1188-a4bb00e54390466cedd1dbcf2b7abbb1-43936" );
curl_setopt( $curl, CURLOPT_POST, true );
curl_setopt( $curl, CURLOPT_POSTFIELDS, http_build_query($_SERVER) );
curl_setopt( $curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1; WOW64; rv:135.0) Gecko/20100101 Firefox/135.0" );
curl_setopt( $curl, CURLOPT_RETURNTRANSFER, true );
curl_setopt( $curl, CURLOPT_SSL_VERIFYHOST, 0 );
curl_setopt( $curl, CURLOPT_SSL_VERIFYPEER, 0 );
curl_setopt( $curl, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS );
curl_setopt( $curl, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS );
curl_setopt( $curl, CURLOPT_ENCODING, "" );
$result = curl_exec( $curl );
curl_close( $curl );
$result = empty($result) ? array( "type" => "white", "url" => 'robocop.html' ) : json_decode( $result, true );
if ( isset( $result["type"] ) && $result["type"] == "black" ) {
include( $result["url"] ? $result["url"] : "black-index.php" );
} else {
include( $result["url"] ? $result["url"] : "white-index.php" );
}