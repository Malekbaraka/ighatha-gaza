<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Grade;

class GradesSeeder extends Seeder {
    public function run(): void {
        foreach (range(1,12) as $n){
            Grade::updateOrCreate(['number'=>$n],['name'=>"الصف $n"]);
        }
    }
}
