<?php

use App\Libraries\LegacyApplicant;
use PHPUnit\Framework\TestCase;

final class LegacyApplicantTest extends TestCase
{
    public function testCardAndStatus(): void
    {
        self::assertSame('1234567890123', LegacyApplicant::card('1-2345-67890-12-3'));
        self::assertSame('', LegacyApplicant::card('123'));
        self::assertTrue(LegacyApplicant::active([[], ['stu_active'=>' กำลังศึกษา ']]));
        self::assertFalse(LegacyApplicant::active([]));
    }

    public function testPrefillsLegacyStudentAndFamilyByCardMatchWithoutBirthdayInput(): void
    {
        $student = ['stu_birthDay'=>'2011-02-03', 'stu_fristName'=>'ทดสอบ'];
        $parents = [['par_relationKey'=>'แม่', 'par_firstName'=>'สมใจ', 'par_career'=>'ครู']];
        $data = LegacyApplicant::defaults([$student], $parents);
        self::assertSame('2554', $data['recruit_birthdayY']);
        self::assertSame('ทดสอบ', $data['recruit_firstName']);
        self::assertSame('ครู', $data['recruit_motherJob']);
        self::assertArrayNotHasKey('recruit_fatherName', $data);
    }
}
