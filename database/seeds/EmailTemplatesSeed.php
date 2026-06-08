<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class EmailTemplatesSeed extends Seeder
{
    private $emailTemplates = [
        [
            'name' => 'Support Workflows',
            'to_email' => 'workflows@arproactive.com',
            'from_name' => 'Workflows Support page',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'User support request from: Workflows > Support',
            'body' => "Hi there, <br>A User of Workflows submitted a support request from the Workflows > Support page",
            'footer' => "Workflows Server",
        ],
        [
            'name' => 'New Task Assigned',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'New Task assigned to you: ',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'New Workflow Assigned',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'New Task assigned to you in Workflow: ',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'New Workflows Assigned',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'New Tasks inside these Workflows assigned to You',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Tasks due date',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'Tasks Due',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'New Facility',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'New Facility was created',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Dashboard Statistics',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'Dashboard',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Welcome',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'Welcome to the Workflow!',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Reset Password',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'Password Reset for Workflows',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Access to company',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'workflows@arproactive.com',
            'subject' => 'You have access to',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Mention Notes',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'no-reply@arproactive.com',
            'subject' => 'mentioned you in a note',
            'body' => "",
            'footer' => "The Team at",
        ],
        [
            'name' => 'Mention Task',
            'to_email' => '',
            'from_name' => '',
            'from_email' => 'no-reply@arproactive.com',
            'subject' => 'mentioned you in a task',
            'body' => "",
            'footer' => "The Team at",
        ],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ( $this->emailTemplates as $template) {
            $currentTemplate = EmailTemplate::firstWhere(['name' => $template['name']]);
            if($currentTemplate){
                $currentTemplate->update([
                    'name' => $template['name'],
                    'to_email' => $template['to_email'],
                    'from_name' => $template['from_name'],
                    'from_email' => $template['from_email'],
                    'subject' => $template['subject'],
                    'body' => $template['body'],
                    'footer' => $template['footer'],
                ]);
            } else {
                EmailTemplate::create([
                    'name' => $template['name'],
                    'to_email' => $template['to_email'],
                    'from_name' => $template['from_name'],
                    'from_email' => $template['from_email'],
                    'subject' => $template['subject'],
                    'body' => $template['body'],
                    'footer' => $template['footer'],
                ]);
            }
        }
    }
}
