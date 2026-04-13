<?php

if (!function_exists('security_log')) {

    function security_log($level, $event, $user = 'guest', $extra = [])
    {
        $request = service('request');

        $log = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event'     => $event,
            'user'      => $user,
            'ip'        => $request->getIPAddress(),
            'device'    => $request->getUserAgent()->getAgentString(),
            'extra'     => $extra,
        ];

        log_message($level, json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}