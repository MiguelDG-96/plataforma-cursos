<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CoursePolicy
{

    public function enrolled(User $user, Course $course) 
    {
        return Auth::user()->courses_enrolled->contains($course);
    }
    public function __construct()
    {
        //
    }
}
