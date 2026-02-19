<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Grade, Subject};

class PalestineSubjectsSeeder extends Seeder
{
    public function run(): void
    {
        $g1_4 = [
            'اللغة العربية','اللغة الإنجليزية','الرياضيات','العلوم','التربية الإسلامية',
            'الدراسات الاجتماعية','التكنولوجيا','الحاسوب','الفنون','التربية الرياضية'
        ];
        $g5_10 = [
            'اللغة العربية','اللغة الإنجليزية','الرياضيات','العلوم','التربية الإسلامية',
            'التاريخ','الجغرافيا','التكنولوجيا','الحاسوب','الفنون','التربية الرياضية'
        ];
        $streams = [
            'scientific' => ['اللغة العربية','اللغة الإنجليزية','الرياضيات (علمي)','الفيزياء','الكيمياء','الأحياء','التكنولوجيا','التربية الإسلامية'],
            'literary' => ['اللغة العربية','اللغة الإنجليزية','الرياضيات (أدبي)','التاريخ','الجغرافيا','العلوم الإنسانية','التربية الإسلامية'],
            'sharia' => ['اللغة العربية','اللغة الإنجليزية','الرياضيات (شرعي)','الفقه وأصوله','علوم القرآن والحديث','العقيدة','التاريخ'],
            'entrepreneurial' => ['اللغة العربية','اللغة الإنجليزية','الرياضيات (ريادي)','ريادة الأعمال','الاقتصاد','إدارة المشاريع','التكنولوجيا'],
            'industrial' => ['اللغة العربية','اللغة الإنجليزية','الرياضيات (صناعي)','دوائر كهربائية','ميكانيك','رسم هندسي','سلامة مهنية','التكنولوجيا'],
        ];

        foreach (range(1,12) as $n) {
            $grade = Grade::where('number',$n)->first();
            if (!$grade) continue;

            if ($n <= 4) {
                foreach (['first','second'] as $sem) {
                    foreach ($g1_4 as $name) {
                        Subject::updateOrCreate(['grade_id'=>$grade->id,'name'=>$name,'semester'=>$sem],['code'=>null,'stream'=>null]);
                    }
                }
            } elseif ($n <= 10) {
                foreach (['first','second'] as $sem) {
                    foreach ($g5_10 as $name) {
                        Subject::updateOrCreate(['grade_id'=>$grade->id,'name'=>$name,'semester'=>$sem],['code'=>null,'stream'=>null]);
                    }
                }
            } else {
                foreach ($streams as $streamKey => $list) {
                    foreach (['first','second'] as $sem) {
                        foreach ($list as $name) {
                            Subject::updateOrCreate(['grade_id'=>$grade->id,'name'=>$name,'semester'=>$sem,'stream'=>$streamKey],['code'=>null]);
                        }
                    }
                }
            }
        }
    }
}
