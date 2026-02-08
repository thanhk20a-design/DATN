<?php

namespace App\Helpers;

class TranslationHelper
{
    /**
     * Dịch giới tính từ English sang Tiếng Việt
     */
    public static function genderToVietnamese($gender)
    {
        $map = [
            'male' => 'Nam',
            'female' => 'Nữ',
            'other' => 'Khác',
        ];
        return $map[$gender] ?? ucfirst($gender);
    }

    /**
     * Dịch trình độ từ English sang Tiếng Việt
     */
    public static function qualificationToVietnamese($qualification)
    {
        $map = [
            'bachelor' => 'Cử nhân',
            'master' => 'Thạc sĩ',
            'doctorate' => 'Tiến sĩ',
            'associate' => 'Cao đẳng',
            'diploma' => 'Bằng cấp',
            'undergraduate' => 'Đại học',
            'postgraduate' => 'Sau đại học',
        ];
        return $map[strtolower($qualification)] ?? ucfirst($qualification);
    }

    /**
     * Dịch trạng thái từ English sang Tiếng Việt
     */
    public static function statusToVietnamese($status)
    {
        $map = [
            'active' => 'Hoạt động',
            'inactive' => 'Không hoạt động',
        ];
        return $map[$status] ?? ucfirst($status);
    }
}
