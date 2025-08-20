<?php
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    return json_encode($data, JSON_UNESCAPED_UNICODE);
}
