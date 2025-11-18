<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Complaint;

class ComplaintPolicy
{
    /*

    | المواطن يستطيع إنشاء الشكوى
     
    */
    public function create(User $user)
    {
        return $user->hasRole('citizen');
    }

    /*

    | يستطيع المواطن رؤية شكاويه فقط

    */
    public function view(User $user, Complaint $complaint)
    {
        if ($user->hasRole('citizen')) {
            return $complaint->user_id === $user->id;
        }

        if ($user->hasRole('employee')) {
            return $complaint->government_agency_id === $user->government_agency_id;
        }

        return $user->hasRole('admin');
    }

    /*
     
     | تحديث الشكوى
     | - المواطن لا يستطيع تحديثها بعد إرسالها
     | - الموظف يستطيع تحديثها إذا كانت ضمن جهته
     | - المشرف يستطيع تعديلها
     
    */
    public function update(User $user, Complaint $complaint)
    {
        if ($user->hasRole('employee')) {
            return $complaint->government_agency_id === $user->government_agency_id;
        }

        return $user->hasRole('admin');
    }

    /*
     
     | حذف الشكوى
     
    */
    public function delete(User $user, Complaint $complaint)
    {
        return $user->hasRole('admin');
    }
}
