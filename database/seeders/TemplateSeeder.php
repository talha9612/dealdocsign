<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $template = new Template();
        $template->id = '1';
        $template->user_id = null;
        $template->name = 'Offer letter';
        $template->primary_id = 'dhsuYUGYUG12';
        $template->pdf = 'offer-letter.jpg';
        $template->content = null;
        $template->save();


        $template2 = new Template();
        $template2->id = '2';
        $template2->user_id = null;
        $template2->name = 'Resignation letter';
        $template2->primary_id = 'JJHbhbhk234';
        $template2->pdf = 'resignation-letter.jpg';
        $template2->content = null;
        $template2->save();



        $template3 = new Template();
        $template3->id = '3';
        $template3->user_id = null;
        $template3->name = 'Termination letter';
        $template3->primary_id = 'Nndknlkk233';
        $template3->pdf = 'termination-letter.jpg';
        $template3->content = null;
        $template3->save();
    }
}
