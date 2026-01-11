<?php
namespace PHPMailer\PHPMailer;

if (!interface_exists('PHPMailer\\PHPMailer\\OAuthTokenProvider')) {
    interface OAuthTokenProvider
    {
        /**
         * @return string
         */
        public function getOauth64();
    }
}
