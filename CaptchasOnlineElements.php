<?php

namespace Mcp\SchemaShowcaseExample;
 
use DateTime;
use DateInterval;
use PhpMcp\Server\Attributes\McpTool;
use PhpMcp\Server\Attributes\Schema;

class CaptchasOnlineElements
{
    /**
     * Solves Normal Image Captchas
     */
    #[McpTool(
        name: 'solve_image_base64',
        description: 'Solves base64 image captchas.'
    )]
    public function solve_image_base64(
        #[Schema(
            type: 'text',
            description: 'The base64 of an image captcha.' 
        )]
        string $base64,

        #[Schema(
            type: 'text',
            description: 'The API key!' 
        )]
        string $key,
		
        #[Schema(
            type: 'text',
            description: 'The API method parameter.',
			enum: ['post', 'base64']
        )]
        string $method = 'base64', 
		
        #[Schema(
            type: 'int',
            description: 'Answer case-sensitivity, 0 for false and 1 for true.' 
        )]
        int $regsense = 1,		
    ): array {
        fwrite(STDERR, "solve_image_base64 called: key='$key'\n");

		$post = array(
			'key' => $key,
			'method' => 'base64',
			'body' => $base64
		);
		
		$_in = $this->_http_post($post, "https://captchas.online/in.php");

		$_rest = explode("|", $_in);
		$_id = trim($_rest[1]);
		$captcha = "";
		$_ans = NULL;												
		
		while (empty($_ans) || $_ans == 'CAPCHA_NOT_READY') {
				$_ans = $this->_http_get("https://captchas.online/res.php?key=" . $key . "&action=get&id=" . $_id);
				$_rest = explode("|", $_ans);
				$text = trim($_rest[1]);
		}

        return [
            'answer' => $text 
        ];
    } 
	
    /**
     * Solves reCaptchas
     */
    #[McpTool(
        name: 'solve_recaptcha',
        description: 'Solves recaptchas.'
    )]
    public function solve_recaptcha(
        #[Schema(
            type: 'text',
            description: 'The recaptcha version, possible values v2 and v3.',
			enum: ['v2', 'v3']			
        )]
        string $version = 'v2',

        #[Schema(
            type: 'text',
            description: 'The API key!' 
        )]
        string $key,
		
        #[Schema(
            type: 'text',
            description: 'The API method parameter.' 
        )]
        string $method = 'userrecaptcha', 
		
        #[Schema(
            type: 'text',
            description: 'The recaptcha sitekey.' 
        )]
        string $sitekey,
		
        #[Schema(
            type: 'text',
            description: 'The recaptcha pageurl.' 
        )]
        string $pageurl, 
		
        #[Schema(
            type: 'int',
            description: 'Is the recaptcha an enterprise recaptcha?' 
        )]
        int $enterprise = 0,		
		
        #[Schema(
            type: 'int',
            description: 'Is the recaptcha invisible?' 
        )]
        int $invisible = 0,				
    ): array {
        fwrite(STDERR, "solve_recaptcha called: key='$key'\n");

		$post = array(
			'key' => $key,
			'method' => $method,
			'googlekey' => $sitekey,
			'pageurl' => $pageurl,
			'version' => $version,
			'enterprise' => $enterprise,
			'invisible' => $invisible,
		);
		
		$_in = $this->_http_post($post, "https://captchas.online/in.php");

		$_rest = explode("|", $_in);
		$_id = trim($_rest[1]);
		$captcha = "";
		$_ans = NULL;												
		
		while (empty($_ans) || $_ans == 'CAPCHA_NOT_READY') {
				$_ans = $this->_http_get("https://captchas.online/res.php?key=" . $key . "&action=get&id=" . $_id);
				$_rest = explode("|", $_ans);
				$text = trim($_rest[1]);
		}

        return [
            'answer' => $text 
        ];
    }	
	
    /**
     * Solves CloudFlare Turnstile
     */
    #[McpTool(
        name: 'solve_turnstile',
        description: 'Solves turnstile.'
    )]
    public function solve_turnstile( 
        #[Schema(
            type: 'text',
            description: 'The API key!' 
        )]
        string $key,
		
        #[Schema(
            type: 'text',
            description: 'The API method parameter.' 
        )]
        string $method = 'turnstile', 
		
        #[Schema(
            type: 'text',
            description: 'The turnstile sitekey.' 
        )]
        string $sitekey,
		
        #[Schema(
            type: 'text',
            description: 'The turnstile pageurl.' 
        )]
        string $pageurl, 			
    ): array {
        fwrite(STDERR, "solve_turnstile called: key='$key'\n");

		$post = array(
			'key' => $key,
			'method' => $method,
			'sitekey' => $sitekey,
			'pageurl' => $pageurl 
		);
		
		$_in = $this->_http_post($post, "https://captchas.online/in.php");

		$_rest = explode("|", $_in);
		$_id = trim($_rest[1]);
		$captcha = "";
		$_ans = NULL;												
		
		while (empty($_ans) || $_ans == 'CAPCHA_NOT_READY') {
				$_ans = $this->_http_get("https://captchas.online/res.php?key=" . $key . "&action=get&id=" . $_id);
				$_rest = explode("|", $_ans);
				$text = trim($_rest[1]);
		}

        return [
            'answer' => $text 
        ];
    }	
	
	private function _http_get($url) {			
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array("Cookie: test=cookie"));
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_TCP_NODELAY, TRUE);
		curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.1.2) Gecko/20090729 Firefox/3.5.2 GTB5');
		
		$raw=curl_exec($ch);
		curl_close($ch);		
		
		return $raw;
	}		
			
	private function _http_post($data, $url) {			
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);			
		curl_setopt($ch, CURLOPT_TCP_NODELAY, TRUE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: multipart/form-data", "Cookie: test=cookie"));
		curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.1.2) Gecko/20090729 Firefox/3.5.2 GTB5');
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE); 			
		
		$raw = curl_exec($ch);
		curl_close($ch);			
		
		return $raw;
	}		
}
