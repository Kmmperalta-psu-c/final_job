<?php

namespace App\Models;

class Job
{
    public static function all()
    {
        return [
            ['id' => 1,
             'title' => 'Software Developer', 
             'salary' => '₱50,000', 
             'description' => 'Develops software applications'],
            ['id' => 2,
             'title' => 'Web Developer', 
             'salary' => '₱45,000', 
             'description' => 'Builds and maintains websites'],
            ['id' => 3,
             'title' => 'Front-End Developer',
             'salary' => '₱40,000', 
             'description' => 'Handles UI/UX design'],
            ['id' => 4,
             'title' => 'Back-End Developer',
             'salary' => '₱55,000', 
             'description' => 'Manages server-side logic'],
            ['id' => 5, 
             'title' => 'Full-Stack Developer',
             'salary' => '₱60,000', 
             'description' => 'Works on both front-end and back-end'],
            ['id' => 6, 
             'title' => 'Data Analyst',
             'salary' => '₱45,000',
             'description' => 'Analyzes business data'],
            ['id' => 7,
             'title' => 'Database Administrator', 
             'salary' => '₱50,000', 
             'description' => 'Manages databases'],
            ['id' => 8, 
            'title' => 'Network Administrator', 
            'salary' => '₱48,000', 
            'description' => 'Maintains network systems'],
            ['id' => 9, 
            'title' => 'Cybersecurity Analyst', 
            'salary' => '₱52,000', 
            'description' => 'Protects systems from threats'],
            ['id' => 10, 
            'title' => 'Mobile App Developer', 
            'salary' => '₱55,000', 
            'description' => 'Creates mobile apps'],
            ['id' => 11,
             'title' => 'System Analyst', 
             'salary' => '₱47,000', 
             'description' => 'Analyzes system requirements'],
            ['id' => 12, 
            'title' => 'IT Support Specialist', 
            'salary' => '₱35,000', 
            'description' => 'Provides technical support'],
            ['id' => 13, 
            'title' => 'QA Tester', 
            'salary' => '₱38,000', 
            'description' => 'Tests software for bugs'],
            ['id' => 14, 'title' => 
            'DevOps Engineer', 'salary' => '₱65,000', 
            'description' => 'Handles deployment pipelines'],
            ['id' => 15, 
            'title' => 'Cloud Engineer', 
            'salary' => '₱70,000', 
            'description' => 'Manages cloud systems'],
        ];
    }

    public static function find($id)
    {
        foreach (self::all() as $job) {
            if ($job['id'] == $id) {
                return $job;
            }
        }

        return null;
    }
}