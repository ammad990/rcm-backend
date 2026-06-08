<?php
namespace App\Helpers;

use Carbon\Carbon;
use DateTime;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use HTMLPurifier;
use HTMLPurifier_Config;

class Util{

    public static function remove_tags($str){
        $toRemove = ['&nbsp;',"\x08"];
        return str_replace($toRemove, ' ',strip_tags(html_entity_decode($str)));
    }

    public static function convertStrToExcelDate($str){
        $date = Carbon::parse($str) ?? null;
        return $date && $date->endOfMonth() ? Date::dateTimeToExcel($date->endOfMonth()) : null;
    }

    public static function getNoteTypeWorkflows($str){
        $noteType = $str;
        if (strpos($str, '\\') !== false) {
            $noteType = explode('\\', $str);
            $noteType = end($noteType) . ' Note';
        }elseif(strpos($str, 'Resident') !== false){
            $noteType = 'Patient Note';
        }elseif($str == ''){
            $noteType = '';
        }
        return $noteType;
    }

    public static function convertCarbonToExcelDate($date, $timezone = null){
        if(!$timezone){
            $timezone = config('app.timezone');
        }
        $date = new DateTime($date);
        $date->setTimezone(new \DateTimeZone($timezone));
        return $date ? Date::dateTimeToExcel($date) : null;
    }

    public static function sanitizeHtml($htmlInput)
    {
        $decodedInput = html_entity_decode($htmlInput, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $config = HTMLPurifier_Config::createDefault();
        $allowedElements = [
            'b', 'i', 'u', 'ol', 'ul', 'li', 'a', 'div', 'br'
        ];
        $config->set('HTML.AllowedElements', implode(',', $allowedElements));
        $allowedAttributes = [
            'a.href', 'a.target', '*.class'
        ];
        $config->set('HTML.AllowedAttributes', implode(',', $allowedAttributes));
        $config->set('CSS.AllowedProperties', '');
        $config->set('HTML.ForbiddenAttributes', 'style');
        $purifier = new \HTMLPurifier($config);
        $cleanHtml = $purifier->purify($decodedInput);
        return $cleanHtml;
    }

}
