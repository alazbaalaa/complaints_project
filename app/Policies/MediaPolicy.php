<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Media;

class MediaPolicy
{
    /**
     * المواطن يستطيع رؤية ملفاته فقط.
     * الموظف يستطيع رؤية ملفات الشكاوى التابعة لجهته.
     * المشرف يستطيع رؤية كل شيء.
     */
    public function view(User $user, Media $media)
    {
        $complaint = $media->complaint;

        // المواطن يرى ملفاته فقط
        if ($user->hasRole('citizen')) {
            return $complaint->user_id === $user->id;
        }

        // الموظف يرى الملفات التابعة لجهته فقط
        if ($user->hasRole('employee')) {
            return $complaint->government_agency_id === $user->government_agency_id;
        }

        // الأدمن يرى كل شيء
        return $user->hasRole('admin');
    }

    /**
     * تحميل الملفات:
     * - المواطن يمكنه رفع الملفات لشكوته
     * - الموظف يستطيع رفع الملفات للشكوى التابعة لجهته
     * - الأدمن يمكنه دائماً
     */
    public function upload(User $user)
    {
        return $user->hasRole('citizen') ||
               $user->hasRole('employee') ||
               $user->hasRole('admin');
    }

    /**
     * حذف الملفات:
     * - الأدمن يستطيع دائماً
     * - الموظف يمكنه حذف ملف قام هو برفعه
     * - المواطن يمكنه حذف ملف رفعه بنفسه
     */
    public function delete(User $user, Media $media)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->id === $media->created_by;
    }
}
