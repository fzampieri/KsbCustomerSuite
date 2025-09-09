<?php
/**
 * ================================================================================
 * Backup copy of Joomla's configuration.php
 * ================================================================================
 *
 * Below you can find the contents of the configuration.php file which was read by
 * the Akeeba Backup Restoration Script when it initialised.
 *
 * This is NOT necessarily the contents of your backed up site's configuration.php
 * file. Every time you run the Restoration Script past the Site Setup page, the
 * configuration.php file gets modified. If you want to reset and start over after
 * going past the Site Setup page you'll need to extract your backup archive again. 
 */?><?php
class JConfig {
	public $MetaAuthor = false;
	public $MetaDesc = '';
	public $MetaKeys = '';
	public $MetaRights = '';
	public $MetaTitle = '1';
	public $MetaVersion = false;
	public $access = 2;
	public $cache_handler = 'file';
	public $cachetime = 15;
	public $caching = 0;
	public $captcha = '0';
	public $cookie_domain = '';
	public $cookie_path = '';
	public $db = 'joomla_db';
	public $dbprefix = 'joom_';
	public $dbtype = 'mysqli';
	public $debug = false;
	public $debug_lang = false;
	public $display_offline_message = 1;
	public $editor = 'tinymce';
	public $error_reporting = 'none';
	public $feed_email = 'author';
	public $feed_limit = 10;
	public $force_ssl = 0;
	public $fromname = 'KSBX Marketing';
	public $ftp_enable = 0;
	public $ftp_host = '';
	public $ftp_pass = '';
	public $ftp_port = '';
	public $ftp_root = '';
	public $ftp_user = '';
	public $gzip = false;
	public $helpurl = 'http://help.joomla.org/proxy/index.php?option=com_help&keyref=Help{major}{minor}:{keyref}';
	public $host = 'db:3306';
	public $lifetime = 1440;
	public $list_limit = 20;
	public $live_site = '';
	public $log_path = '/var/www/html/administrator/logs';
	public $mailer = 'smtp';
	public $mailfrom = 'ksbinc.marketing@ksb.com';
	public $mailonline = true;
	public $memcache_compress = '1';
	public $memcache_persist = '1';
	public $memcache_server_host = 'localhost';
	public $memcache_server_port = '11211';
	public $offline = false;
	public $offline_image = '';
	public $offline_message = 'This site is down for maintenance.<br /> Please check back again soon.';
	public $offset = 'UTC';
	public $offset_user = 'UTC';
	public $password = 'plantbatterystapler598';
	public $robots = 'noindex, nofollow';
	public $secret = '';
	public $sef = true;
	public $sef_rewrite = true;
	public $sef_suffix = false;
	public $sendmail = '/usr/sbin/sendmail';
	public $session_handler = 'database';
	public $sitename = 'Customer Suite';
	public $sitename_pagetitles = 1;
	public $smtpauth = false;
	public $smtphost = 'mailrelay.giw.loc';
	public $smtppass = '';
	public $smtpport = 25;
	public $smtpsecure = 'none';
	public $smtpuser = '';
	public $tmp_path = '/var/www/html/tmp';
	public $unicodeslugs = false;
	public $user = 'joomla';
	public $cache_platformprefix = false;
	public $memcached_persist = true;
	public $memcached_compress = false;
	public $memcached_server_host = 'localhost';
	public $memcached_server_port = 11211;
	public $redis_persist = true;
	public $redis_server_host = 'localhost';
	public $redis_server_port = 6379;
	public $redis_server_db = 0;
	public $dbencryption = 0;
	public $dbsslkey = '';
	public $dbsslcert = '';
	public $dbsslverifyservercert = false;
	public $dbsslca = '';
	public $dbsslcipher = '';
	public $debug_lang_const = true;
	public $cors = false;
	public $cors_allow_origin = '*';
	public $cors_allow_headers = 'Content-Type,X-Joomla-Token';
	public $cors_allow_methods = '';
	public $behind_loadbalancer = false;
	public $proxy_enable = false;
	public $proxy_host = '';
	public $proxy_port = '';
	public $proxy_user = '';
	public $massmailoff = false;
	public $replyto = '';
	public $replytoname = '';
	public $session_filesystem_path = '';
	public $session_memcached_server_host = 'localhost';
	public $session_memcached_server_port = 11211;
	public $session_redis_persist = 1;
	public $session_redis_server_host = 'localhost';
	public $session_redis_server_port = 6379;
	public $session_redis_server_db = 0;
	public $shared_session = true;
	public $session_metadata = true;
	public $session_metadata_for_guest = true;
	public $frontediting = 1;
	public $log_everything = 0;
	public $log_deprecated = 0;
	public $log_priorities = array('0' => 'all');
	public $log_categories = '';
	public $log_category_mode = 0;
	public $asset_id = '1';
	public $redis_server_auth = '';
	public $session_redis_server_auth = '';
	public $session_name = 'dWQx8W0hR7rvqR9i';
}