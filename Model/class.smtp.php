<?php
/**
 * SMTP Helper Class theo tài liệu hướng dẫn
 */
class SMTP {
    const VERSION = '5.2.28';
    const CRLF = "\r\n";
    const DEFAULT_PORT = 25;
    const MAX_LINE_LENGTH = 998;

    public $do_debug = 0;
    public $Debugoutput = 'echo';
    public $do_verp = false;
    public $Timeout = 300;
    public $Timelimit = 300;

    public function connect($host, $port = null, $timeout = 30) {
        return true;
    }

    public function close() {
        return true;
    }
}
?>
