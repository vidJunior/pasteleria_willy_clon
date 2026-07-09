<?php
class Utils {
    // Generar slug para URLs
    public static function slug($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return empty($text) ? 'n-a' : $text;
    }

    // Formatear precio
    public static function formatMoney($amount) {
        return 'S/ ' . number_format($amount, 2, '.', ',');
    }

    // Generar enlace de WhatsApp
    public static function whatsappUrl($phone, $message) {
        return 'https://api.whatsapp.com/send?phone=' . $phone . '&text=' . urlencode($message);
    }

    // Sanitizar datos (XSS simple)
    public static function sanitize($data) {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::sanitize($value);
            }
        } else {
            $data = htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
        }
        return $data;
    }

    // Formatear fecha
    public static function formatDate($date) {
        if (empty($date)) return '';
        $timestamp = strtotime($date);
        $days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        $months = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        
        $dayName = $days[date('w', $timestamp)];
        $dayNum = date('j', $timestamp);
        $monthName = $months[(int)date('n', $timestamp)];
        $year = date('Y', $timestamp);
        
        return "$dayNum de $monthName, $year";
    }
}
