<?php

namespace App\Libraries;

final class LegacyApplicant
{
    public static function card($value): string
    {
        $digits = is_string($value) ? str_replace('-', '', trim($value)) : '';
        return preg_match('/^[0-9]{13}$/D', $digits) ? $digits : '';
    }

    public static function active(array $students): bool
    {
        foreach ($students as $student) {
            if (trim($student['stu_active'] ?? '') === 'กำลังศึกษา') {
                return true;
            }
        }
        return false;
    }

    public static function defaults(array $students, array $parents): array
    {
        if (self::active($students)) {
            return [];
        }
        foreach ($students as $student) {
            if (!preg_match('/^(\d{4})-(\d\d)-(\d\d)$/D', $student['stu_birthDay'] ?? '', $date)
                || !checkdate((int)$date[2], (int)$date[3], (int)$date[1])) {
                continue;
            }
            [, $year, $month, $day] = $date;
            $year = (string)((int)$year + 543);
            $data = ['recruit_birthdayD'=>$day, 'recruit_birthdayM'=>$month, 'recruit_birthdayY'=>$year];
            $fields = [
                'prefix'=>'prefix', 'fristName'=>'firstName', 'lastName'=>'lastName',
                'nickName'=>'nickname', 'phone'=>'phone', 'race'=>'race',
                'nationality'=>'nationality', 'religion'=>'religion', 'hNumber'=>'homeNumber',
                'hMoo'=>'homeGroup', 'hRoad'=>'homeRoad', 'hTambon'=>'homeSubdistrict',
                'hDistrict'=>'homedistrict', 'hProvince'=>'homeProvince', 'hPostCode'=>'homePostcode',
                'schoolfrom'=>'oldSchool', 'schoolDistrict'=>'district', 'schoolProvince'=>'province',
            ];
            foreach ($fields as $source => $target) {
                $data['recruit_'.$target] = trim($student['stu_'.$source] ?? '');
            }
            foreach ($parents as $parent) {
                $role = ['พ่อ'=>'father', 'แม่'=>'mother', 'ผู้ปกครอง'=>'guardian'][trim($parent['par_relationKey'] ?? '')] ?? null;
                if ($role) {
                    $data["recruit_{$role}Name"] = trim(($parent['par_firstName'] ?? '').' '.($parent['par_lastName'] ?? ''));
                    $data["recruit_{$role}Job"] = trim($parent['par_career'] ?? '');
                }
            }
            return array_filter($data, static fn($value) => $value !== '');
        }
        return [];
    }
}
