<?php

namespace App\Helpers;

use App\Models\SettingsModel;

class SettingsHelper
{
    private static $settings = null;
    private static $model = null;

    public static function init()
    {
        if (self::$model === null) {
            self::$model = new SettingsModel();
            self::$settings = self::$model->getAllSettings();
        }
    }

    public static function get($key, $default = null)
    {
        self::init();
        return isset(self::$settings[$key]) ? self::$settings[$key] : $default;
    }

    public static function formatDate($date, $format = null)
    {
        self::init();
        
        if ($format === null) {
            $format = self::get('date_format', 'Y-m-d');
        }
        
        if (empty($date)) {
            return '';
        }
        
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        return date($format, $timestamp);
    }

    public static function formatDateTime($datetime, $format = null)
    {
        self::init();
        
        if ($format === null) {
            $format = self::get('date_format', 'Y-m-d') . ' H:i';
        }
        
        if (empty($datetime)) {
            return '';
        }
        
        $timestamp = is_numeric($datetime) ? $datetime : strtotime($datetime);
        return date($format, $timestamp);
    }

    public static function setTimezone()
    {
        self::init();
        $timezone = self::get('timezone', 'UTC');
        
        if ($timezone && $timezone !== 'UTC') {
            date_default_timezone_set($timezone);
        }
    }

    public static function getCompanyName()
    {
        self::init();
        return self::get('company_name', 'ERP System');
    }

    public static function getCompanyLogo()
    {
        self::init();
        return self::get('company_logo', '');
    }

    public static function getFavicon()
    {
        self::init();
        $favicon = self::get('favicon', '');
        
        // If no custom favicon, use company logo
        if (empty($favicon)) {
            return self::get('company_logo', '');
        }
        
        return $favicon;
    }

    public static function getCurrencySymbol()
    {
        self::init();
        return self::get('currency_symbol', '$');
    }

    public static function formatCurrency($amount)
    {
        $symbol = self::getCurrencySymbol();
        return $symbol . number_format($amount, 2);
    }
}
