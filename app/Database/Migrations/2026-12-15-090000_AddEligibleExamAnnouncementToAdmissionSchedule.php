<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEligibleExamAnnouncementToAdmissionSchedule extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('schedule_eligible_announce', 'tb_admission_schedule')) {
            return;
        }

        $this->forge->addColumn('tb_admission_schedule', [
            'schedule_eligible_announce' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'schedule_exam',
                'comment' => 'วันประกาศรายชื่อผู้มีสิทธิ์สอบ',
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->fieldExists('schedule_eligible_announce', 'tb_admission_schedule')) {
            $this->forge->dropColumn('tb_admission_schedule', 'schedule_eligible_announce');
        }
    }
}
