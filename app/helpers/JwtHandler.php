<?php
class JwtHandler
{
    private static $secret_key = "CORE_API_SECRET_KEY_123456!"; // Thay đổi khóa bí mật này
    private static $expire_time = 3600; // Token có hạn trong 1 giờ (3600 giây)

    // 1. Tạo Token JWT khi đăng nhập thành công
    public static function generateToken($user)
    {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        
        $payload = json_encode([
            'iss' => 'localhost',
            'iat' => time(),
            'exp' => time() + self::$expire_time,
            'user_id' => $user['id'] ?? $user->id,
            'email' => $user['email'] ?? $user->email,
            'role' => $user['role'] ?? $user->role ?? 'user' // Không chứa mật khẩu
        ]);

        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);

        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secret_key, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    // 2. Xác thực và giải mã Token JWT từ Header
    public static function validateToken()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Unauthorized. Thiếu token hợp lệ!"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $token = $matches[1];
        $tokenParts = explode('.', $token);
        if (count($tokenParts) !== 3) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Token không đúng định dạng."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        list($header, $payload, $signature) = $tokenParts;

        // Kiểm tra chữ ký hợp lệ
        $validSignature = self::base64UrlEncode(hash_hmac('sha256', $header . "." . $payload, self::$secret_key, true));
        if ($signature !== $validSignature) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Token sai hoặc đã bị chỉnh sửa trái phép."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $data = json_decode(self::base64UrlDecode($payload), true);

        // Kiểm tra thời gian hết hạn (exp)
        if (isset($data['exp']) && $data['exp'] < time()) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Token đã hết hạn sử dụng."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        return $data; // Trả về dữ liệu user đã giải mã trong payload
    }

    private static function base64UrlEncode($data) {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    private static function base64UrlDecode($data) {
        $urlSign = str_replace(['-', '_'], ['+', '/'], $data);
        $remain = strlen($urlSign) % 4;
        if ($remain) {
            $urlSign .= str_repeat('=', 4 - $remain);
        }
        return base64_decode($urlSign);
    }
}